<?php

namespace App\Controllers;

use App\Libraries\HelpRenderer;
use App\Libraries\HelpRepository;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * The help center: /{locale}/help, /{locale}/help/{section}, /{locale}/help/{section}/{page}.
 * Pages are Markdown files under content/help; see App\Libraries\HelpRepository.
 */
class Help extends BaseController
{
    /**
     * Help home: every section with its articles
     * @return string
     */
    public function index(): string
    {
        $locale = $this->request->getLocale();
        return view('help/home', $this->data($locale) + [
            'pageTitle'       => lang('Help.title'),
            'pageDescription' => lang('Help.intro'),
        ]);
    }

    /**
     * A section's page (its _index.md and the list of its articles) or one article
     * @param string      $section
     * @param string|null $page
     * @return string
     */
    public function show(string $section, ?string $page = null): string
    {
        $locale = $this->request->getLocale();
        $repo   = service('helpRepository');
        $data   = $this->data($locale);
        $nav    = $data['nav'];
        $doc    = $repo->find($locale, $section, $page);
        $navSection = current(array_filter($nav, static fn (array $s) => $s['slug'] === $section)) ?: null;
        if ($doc === null && ($page !== null || $navSection === null)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $rendered = ['html' => '', 'toc' => []];
        if ($doc !== null) {
            $renderer = new HelpRenderer(lang('Help.callout'));
            $rendered = $renderer->render($doc['body'], function (string $s, ?string $p) use ($repo, $locale): ?array {
                $target = $repo->find($locale, $s, $p);
                return $target === null ? null : ['url' => self::url($locale, $s, $p), 'title' => $target['title']];
            });
        }
        // previous and next article, across sections, in the order of the navigation
        $flat = [];
        foreach ($nav as $s) {
            foreach ($s['pages'] as $p) {
                $flat[] = ['url' => self::url($locale, $s['slug'], $p['slug']), 'title' => $p['title'], 'key' => $s['slug'] . '/' . $p['slug']];
            }
        }
        $at   = $page === null ? false : array_search($section . '/' . $page, array_column($flat, 'key'), true);
        $editBase = getenv('HELP_EDIT_URL');
        return view('help/article', $data + [
            'pageTitle'       => $doc['title'] ?? $navSection['title'],
            'pageDescription' => ($doc['meta']['description'] ?? '') !== '' ? $doc['meta']['description'] : lang('Help.intro'),
            'section'         => $section,
            'page'            => $page,
            'sectionTitle'    => $navSection['title'] ?? HelpRepository::humanize($section),
            'sectionPages'    => $page === null ? ($navSection['pages'] ?? []) : [],
            'doc'             => $doc,
            'html'            => $rendered['html'],
            'toc'             => $rendered['toc'],
            'prev'            => $at !== false && $at > 0 ? $flat[$at - 1] : null,
            'next'            => $at !== false && $at < count($flat) - 1 ? $flat[$at + 1] : null,
            'editUrl'         => $doc !== null && $editBase ? rtrim($editBase, '/') . '/' . $doc['locale'] . '/' . $section . '/' . ($page ?? '_index') . '.md' : null,
        ]);
    }

    /**
     * The address of a help page in $locale
     */
    public static function url(string $locale, ?string $section = null, ?string $page = null): string
    {
        return base_url(implode('/', array_filter([$locale, 'help', $section, $page], static fn ($p) => $p !== null)));
    }

    private function data(string $locale): array
    {
        return [
            'locale' => $locale,
            'css'    => listTypefaces($locale),
            'slug'   => 'help',
            'nav'    => service('helpRepository')->navigation($locale),
        ];
    }
}
