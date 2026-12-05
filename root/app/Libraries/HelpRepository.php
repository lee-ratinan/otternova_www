<?php

namespace App\Libraries;

/**
 * The help center's pages: Markdown files under content/help/<locale>/<section>/<page>.md
 *
 *  - <section>/_index.md is the section's own page (optional); every other .md file in it is an article.
 *  - Each file may start with a front-matter block of `key: value` lines between two `---` lines:
 *    title, description, order (lower comes first), updated (Y-m-d), source_rev.
 *  - The source locale (en-US) decides which sections and articles exist. A page missing in the visitor's
 *    language is served from the source locale, marked as a fallback.
 *  - Section and page names are the same in every language and must match self::SLUG, so a name can never
 *    reach outside the content folder.
 */
class HelpRepository
{
    public const SLUG = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    private const LOCALE = '/^[A-Za-z]{2,3}(?:-[A-Za-z0-9]{2,4})?$/';

    private string $root;

    public function __construct(?string $root = null, private readonly string $sourceLocale = 'en-US')
    {
        $this->root = rtrim($root ?? ROOTPATH . 'content/help', '/');
    }

    public static function isSlug(string $name): bool
    {
        return preg_match(self::SLUG, $name) === 1;
    }

    public function sourceLocale(): string
    {
        return $this->sourceLocale;
    }

    /**
     * One page in $locale, or in the source locale when it has no translation yet
     * @param string      $locale
     * @param string      $section
     * @param string|null $page null for the section's own page (_index.md)
     * @return array{section: string, page: ?string, locale: string, fallback: bool, path: string, meta: array<string, string>, title: string, body: string}|null
     */
    public function find(string $locale, string $section, ?string $page = null): ?array
    {
        if (! self::isSlug($section) || ($page !== null && ! self::isSlug($page)) || preg_match(self::LOCALE, $locale) !== 1) {
            return null;
        }
        foreach (array_unique([$locale, $this->sourceLocale]) as $try) {
            $path = $this->root . '/' . $try . '/' . $section . '/' . ($page ?? '_index') . '.md';
            if (! is_file($path)) {
                continue;
            }
            [$meta, $body] = self::parse((string) file_get_contents($path));
            return [
                'section'  => $section,
                'page'     => $page,
                'locale'   => $try,
                'fallback' => $try !== $locale,
                'path'     => $path,
                'meta'     => $meta,
                'title'    => $meta['title'] ?? self::humanize($page ?? $section),
                'body'     => $body,
            ];
        }
        return null;
    }

    /**
     * Every section of the source locale with its articles, titled in $locale where a translation exists, in order
     * @param string $locale
     * @return list<array{slug: string, title: string, description: string, order: int, pages: list<array{slug: string, title: string, description: string, order: int}>}>
     */
    public function navigation(string $locale): array
    {
        $sections = [];
        foreach ($this->entries($this->root . '/' . $this->sourceLocale) as $section) {
            if (! is_dir($this->root . '/' . $this->sourceLocale . '/' . $section) || ! self::isSlug($section)) {
                continue;
            }
            $pages = [];
            foreach ($this->entries($this->root . '/' . $this->sourceLocale . '/' . $section) as $file) {
                $slug = substr($file, 0, -3);
                if (! str_ends_with($file, '.md') || ! self::isSlug($slug)) {
                    continue;
                }
                $doc = $this->find($locale, $section, $slug);
                if ($doc !== null) {
                    $pages[] = $this->summary($slug, $doc, $section, $slug);
                }
            }
            $index = $this->find($locale, $section);
            if ($index === null && $pages === []) {
                continue;
            }
            usort($pages, self::byOrder(...));
            $sections[] = $this->summary($section, $index ?? ['title' => self::humanize($section), 'meta' => [], 'fallback' => true], $section, null) + ['pages' => $pages];
        }
        usort($sections, self::byOrder(...));
        return $sections;
    }

    /**
     * Front matter and body of a Markdown file. Only flat `key: value` lines; lines starting with # are comments.
     * @param string $text
     * @return array{0: array<string, string>, 1: string}
     */
    public static function parse(string $text): array
    {
        $text = str_replace("\r\n", "\n", preg_replace('/^\xEF\xBB\xBF/', '', $text));
        if (preg_match('/^---\n(.*?)\n---[ \t]*(?:\n|$)/s', $text, $m) !== 1) {
            return [[], $text];
        }
        $meta = [];
        foreach (explode("\n", $m[1]) as $line) {
            if (preg_match('/^([A-Za-z0-9_-]+)\s*:\s*(.*)$/', $line, $kv) !== 1 || str_starts_with(ltrim($line), '#')) {
                continue;
            }
            $value = trim($kv[2]);
            if (strlen($value) >= 2 && ($value[0] === '"' || $value[0] === "'") && $value[-1] === $value[0]) {
                $value = substr($value, 1, -1);
            }
            $meta[strtolower($kv[1])] = $value;
        }
        return [$meta, substr($text, strlen($m[0]))];
    }

    /**
     * "set-up-your-store" → "Set up your store", for a page with no title
     */
    public static function humanize(string $slug): string
    {
        return ucfirst(str_replace('-', ' ', $slug));
    }

    /**
     * @return list<string> names in $dir, without dot files
     */
    private function entries(string $dir): array
    {
        if (! is_dir($dir)) {
            return [];
        }
        return array_values(array_filter(scandir($dir) ?: [], static fn (string $name) => $name[0] !== '.'));
    }

    /**
     * Title and description in the visitor's language; the order always from the source locale, so a translation
     * cannot move a page
     */
    private function summary(string $slug, array $doc, string $section, ?string $page): array
    {
        $source = $doc['fallback'] ? $doc : $this->find($this->sourceLocale, $section, $page);
        return [
            'slug'        => $slug,
            'title'       => $doc['title'],
            'description' => $doc['meta']['description'] ?? '',
            'order'       => (int) ($source['meta']['order'] ?? 1000),
        ];
    }

    private static function byOrder(array $a, array $b): int
    {
        return [$a['order'], $a['title']] <=> [$b['order'], $b['title']];
    }
}
