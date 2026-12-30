<?php

namespace App\Controllers;

use App\Libraries\BlogPosts;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * The blog: /{locale}/blog (?tag=<ID>&page=<n>) and /{locale}/blog/{slug}. The posts come from WordPress; see
 * App\Libraries\BlogPosts.
 */
class Blog extends BaseController
{
    /**
     * The latest posts in the visitor's language, all or those of one tag
     * @return RedirectResponse|string
     */
    public function index(): RedirectResponse|string
    {
        $locale = $this->request->getLocale();
        $blog   = new BlogPosts();
        $page   = max(1, $this->number('page'));
        $tagId  = $this->number('tag');
        $tag    = $tagId > 0 ? $blog->tag($tagId) : null;
        if ($tag === false) {
            throw PageNotFoundException::forPageNotFound();
        }
        $list = $tagId > 0 && $tag === null ? null : $blog->page($locale, $page, $tagId);
        if ($list === false) { // an old link can point past the last page
            return redirect()->to(self::listUrl($locale, $tagId));
        }
        if ($list === null) {
            return $this->unavailable($locale);
        }
        return view('blog/index', $this->data($locale) + [
            'posts'  => $list['posts'],
            'pages'  => $list['pages'],
            'page'   => $page,
            'tag'    => $tag,
            // only the first page of the full list should be found in search
            'robots' => $page > 1 || $tag !== null ? 'noindex, follow' : null,
        ]);
    }

    /**
     * One post. It is shown under every locale, so that switching language does not lose it, but its address for
     * search engines is the one in the language it is written in.
     * @param string $key
     * @return string
     */
    public function show(string $key): string
    {
        $locale = $this->request->getLocale();
        $post   = (new BlogPosts())->find($key);
        if ($post === false) {
            throw PageNotFoundException::forPageNotFound();
        }
        if ($post === null) {
            return $this->unavailable($locale);
        }
        return view('blog/post', $this->data($locale) + [
            'pageTitle'       => $post['title'],
            'pageDescription' => mb_strimwidth($post['excerpt'], 0, 160, '…'),
            'canonicalUrl'    => self::postUrl($post['locale'], $post['key']),
            'post'            => $post,
        ]);
    }

    /**
     * The address of the list in $locale
     */
    public static function listUrl(string $locale, int $tagId = 0, int $page = 1): string
    {
        $query = http_build_query(array_filter(['tag' => $tagId, 'page' => $page > 1 ? $page : 0]));
        return base_url($locale . '/blog') . ($query === '' ? '' : '?' . $query);
    }

    public static function postUrl(string $locale, string $key): string
    {
        return base_url($locale . '/blog/' . $key);
    }

    private function unavailable(string $locale): string
    {
        $this->response->setStatusCode(503);
        return view('blog/index', $this->data($locale) + ['posts' => null, 'pages' => 1, 'page' => 1, 'tag' => null, 'robots' => 'noindex']);
    }

    /**
     * A whole number from the query string; 0 when it is missing or anything else (?tag[]=… arrives as an array)
     */
    private function number(string $name): int
    {
        $value = $this->request->getGet($name);
        return is_string($value) && preg_match('/^\d{1,9}$/', $value) ? (int) $value : 0;
    }

    private function data(string $locale): array
    {
        return [
            'locale' => $locale,
            'css'    => listTypefaces($locale),
            'slug'   => 'blog',
        ];
    }
}
