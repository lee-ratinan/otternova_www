<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Exceptions\HTTPException;

/**
 * Reads the blog posts, which live in WordPress (LINK_BLOG), through its REST API. Answers are cached for a few
 * minutes; an old copy stands in while WordPress is down.
 *
 * Every lookup returns the data, false when WordPress says there is no such thing, or null when it could not tell.
 */
class BlogPosts
{
    /**
     * The WordPress category (ID) whose posts each locale lists. When posts in another language start, change its
     * number here.
     */
    public const LOCALE_CATEGORIES = [
        'en-US' => 5, // lang-en-us
        'th'    => 4, // lang-th
        'id'    => 5,
        'ja'    => 5,
        'ko'    => 5,
        'ms'    => 5,
        'zh-SG' => 5,
        'zh-TW' => 5,
    ];
    public const PER_PAGE = 10;

    private const FRESH_FOR = 10 * MINUTE;
    private const KEEP_FOR  = MONTH;
    private const FIELDS    = 'id,slug,date_gmt,title,excerpt,categories,_links,_embedded';
    private const EMBED     = 'author,wp:featuredmedia,wp:term';

    /**
     * One page of a locale's posts, latest first
     * @param string $locale
     * @param int    $page
     * @param int    $tagId 0 for every tag
     * @return array{posts: list<array>, pages: int}|false|null false past the last page
     */
    public function page(string $locale, int $page = 1, int $tagId = 0): array|false|null
    {
        $category = self::LOCALE_CATEGORIES[$locale] ?? self::LOCALE_CATEGORIES['en-US'];
        $query    = ['categories' => $category, 'per_page' => self::PER_PAGE, 'page' => $page, '_fields' => self::FIELDS, '_embed' => self::EMBED];
        if ($tagId > 0) {
            $query['tags'] = $tagId;
        }
        return $this->fetch("blog_list_{$category}_{$tagId}_{$page}", 'posts', $query, fn (array $rows, int $pages) => [
            'posts' => array_map($this->shape(...), array_values(array_filter($rows, static fn (array $row) => empty($row['excerpt']['protected'])))),
            'pages' => max(1, $pages),
        ]);
    }

    /**
     * One post with its content
     * @param string $key its slug, or its ID (see shape())
     * @return array|false|null
     */
    public function find(string $key): array|false|null
    {
        $query = [ctype_digit($key) ? 'include' : 'slug' => $key, '_fields' => self::FIELDS . ',content', '_embed' => self::EMBED];
        return $this->fetch('blog_post_' . md5($key), 'posts', $query, function (array $rows) {
            if (!isset($rows[0]) || !empty($rows[0]['content']['protected'])) {
                return false;
            }
            return $this->shape($rows[0]) + ['html' => $rows[0]['content']['rendered'] ?? ''];
        });
    }

    /**
     * @param int $id
     * @return array{id: int, name: string}|false|null
     */
    public function tag(int $id): array|false|null
    {
        return $this->fetch('blog_tag_' . $id, 'tags/' . $id, ['_fields' => 'id,name'], fn (array $row) => ['id' => $row['id'], 'name' => $this->plainText($row['name'])]);
    }

    /**
     * @param string   $key   cache key
     * @param string   $path  under wp-json/wp/v2/
     * @param array    $query
     * @param callable $shape turns the decoded answer (and the number of pages) into what is cached and returned
     */
    private function fetch(string $key, string $path, array $query, callable $shape): array|false|null
    {
        $cached = cache($key);
        if ($cached && $cached['time'] > time() - self::FRESH_FOR) {
            return $cached['data'];
        }
        $old = $cached['data'] ?? null;
        try {
            $response = service('curlrequest')->get(rtrim((string) getenv('LINK_BLOG'), '/') . '/wp-json/wp/v2/' . $path, [
                'query'           => $query,
                'timeout'         => 5,
                'connect_timeout' => 2,
                'http_errors'     => false,
                'headers'         => ['Accept' => 'application/json'],
            ]);
        } catch (HTTPException $e) {
            log_message('error', "Blog $path not loaded: " . $e->getMessage());
            return $old;
        }
        $body = json_decode((string) $response->getBody(), true);
        // Go by WordPress's own code, not the status: a broken or blocked API can answer 404 too
        if (in_array($body['code'] ?? '', ['rest_post_invalid_page_number', 'rest_term_invalid'], true)) {
            cache()->delete($key);
            return false;
        }
        if ($response->getStatusCode() !== 200 || !is_array($body)) {
            log_message('error', "Blog $path not loaded: HTTP " . $response->getStatusCode());
            return $old;
        }
        $data = $shape($body, (int) $response->getHeaderLine('X-WP-TotalPages'));
        if ($data === false) {
            cache()->delete($key);
            return false;
        }
        cache()->save($key, ['time' => time(), 'data' => $data], self::KEEP_FOR);
        return $data;
    }

    /**
     * What the pages need of a post. Everything is plain text, to be escaped by the view.
     */
    private function shape(array $row): array
    {
        $media  = $row['_embedded']['wp:featuredmedia'][0] ?? [];
        $terms  = array_merge(...($row['_embedded']['wp:term'] ?? []));
        $locale = array_search($row['categories'][0] ?? 0, self::LOCALE_CATEGORIES, true);
        foreach ($row['categories'] ?? [] as $category) {
            $locale = $locale ?: array_search($category, self::LOCALE_CATEGORIES, true);
        }
        return [
            // the last part of its address. A slug in Thai, say, is not allowed in this site's URLs, so the ID stands in;
            // so it does for an all-digit slug, which find() would take for an ID
            'key'     => preg_match('/^(?!\d+$)[a-z0-9_-]+$/', $row['slug']) ? $row['slug'] : (string) $row['id'],
            'locale'  => $locale ?: 'en-US', // the language it is written in
            'date'    => $row['date_gmt'] . '+00:00',
            'title'   => $this->plainText($row['title']['rendered'] ?? ''),
            'excerpt' => $this->plainText($row['excerpt']['rendered'] ?? ''),
            'author'  => $row['_embedded']['author'][0]['name'] ?? '',
            'image'   => isset($media['source_url']) ? [
                'full'   => $media['source_url'],
                'medium' => $media['media_details']['sizes']['medium_large']['source_url'] ?? $media['source_url'],
                'alt'    => $media['alt_text'] ?? '',
            ] : null,
            'tags'    => array_values(array_map(
                fn (array $term) => ['id' => $term['id'], 'name' => $this->plainText($term['name'])],
                array_filter($terms, static fn (array $term) => ($term['taxonomy'] ?? '') === 'post_tag')
            )),
        ];
    }

    private function plainText(string $html): string
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $text));
    }
}
