<?php

namespace App\Libraries;

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\CommonMark\Node\Block\Heading;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\Extension\HeadingPermalink\HeadingPermalink;
use League\CommonMark\Extension\HeadingPermalink\HeadingPermalinkExtension;
use League\CommonMark\MarkdownConverter;
use League\CommonMark\Node\StringContainerInterface;

/**
 * Turns a help page's Markdown into HTML, server-side:
 *  - GitHub-flavoured Markdown (tables, task lists, autolinks); raw HTML in the Markdown is escaped, unsafe links dropped
 *  - an id on every heading, and the level 2 and 3 headings as the page's contents list
 *  - wiki links: [[section/page]], [[section]] and [[section/page|label]]
 *  - callouts: a block quote starting with [!NOTE], [!TIP], [!IMPORTANT], [!WARNING] or [!CAUTION]
 */
class HelpRenderer
{
    public const CALLOUTS = ['note' => 'info', 'tip' => 'success', 'important' => 'primary', 'warning' => 'warning', 'caution' => 'danger'];

    private MarkdownConverter $converter;

    /**
     * @param array<string, string> $calloutLabels callout type (note, tip…) => its heading in the visitor's language
     */
    public function __construct(private readonly array $calloutLabels = [])
    {
        $environment = new Environment([
            'html_input'         => 'escape',
            'allow_unsafe_links' => false,
            'max_nesting_level'  => 50,
            'heading_permalink'  => [
                'html_class'          => 'heading-anchor',
                'id_prefix'           => '',
                'fragment_prefix'     => '',
                'apply_id_to_heading' => true,
                'insert'              => 'after',
                'symbol'              => '#',
                'aria_hidden'         => true,
                'min_heading_level'   => 2,
                'max_heading_level'   => 4,
            ],
        ]);
        $environment->addExtension(new CommonMarkCoreExtension());
        $environment->addExtension(new GithubFlavoredMarkdownExtension());
        $environment->addExtension(new HeadingPermalinkExtension());
        $this->converter = new MarkdownConverter($environment);
    }

    /**
     * @param string                                                  $markdown
     * @param callable(string $section, ?string $page): ?array{url: string, title: string} $resolveLink
     *        a wiki link's target, or null when there is no such page (the link is then left as plain text)
     * @return array{html: string, toc: list<array{id: string, text: string, level: int}>}
     */
    public function render(string $markdown, callable $resolveLink): array
    {
        $result = $this->converter->convert($this->wikiLinks($markdown, $resolveLink));
        $toc    = [];
        foreach ($result->getDocument()->iterator() as $node) {
            if (! $node instanceof Heading || $node->getLevel() > 3 || $node->getLevel() < 2) {
                continue;
            }
            $id   = null;
            $text = '';
            foreach ($node->iterator() as $child) {
                if ($child instanceof HeadingPermalink) {
                    $id = $child->getSlug();
                } elseif ($child instanceof StringContainerInterface) {
                    $text .= $child->getLiteral();
                }
            }
            if ($id !== null) {
                $toc[] = ['id' => $id, 'text' => trim($text), 'level' => $node->getLevel()];
            }
        }
        return ['html' => $this->callouts($result->getContent()), 'toc' => $toc];
    }

    /**
     * [[section/page|label]] → a Markdown link, outside fenced code blocks
     */
    private function wikiLinks(string $markdown, callable $resolveLink): string
    {
        $parts = preg_split('/(^[ ]{0,3}(`{3,}|~{3,}).*?^[ ]{0,3}\2[ \t]*$)/ms', $markdown, -1, PREG_SPLIT_DELIM_CAPTURE);
        $out   = '';
        // preg_split gives: text, fence block, fence marker, text, fence block, fence marker, …
        foreach ($parts as $i => $part) {
            if ($i % 3 === 2) {
                continue;
            }
            if ($i % 3 === 1) {
                $out .= $part;
                continue;
            }
            $out .= preg_replace_callback(
                '/\[\[([a-z0-9-]+)(?:\/([a-z0-9-]+))?(?:\|([^\]\n]+))?\]\]/',
                static function (array $m) use ($resolveLink): string {
                    $target = $resolveLink($m[1], ($m[2] ?? '') !== '' ? $m[2] : null);
                    $label  = trim($m[3] ?? '');
                    if ($target === null) {
                        log_message('warning', 'Help: wiki link to a missing page: ' . $m[0]);
                        return self::escapeText($label !== '' ? $label : $m[1] . (($m[2] ?? '') !== '' ? '/' . $m[2] : ''));
                    }
                    return '[' . self::escapeText($label !== '' ? $label : $target['title']) . '](<' . $target['url'] . '>)';
                },
                $part
            );
        }
        return $out;
    }

    /**
     * <blockquote><p>[!TIP] … → <blockquote class="callout alert alert-success"><p class="callout-title">Tip</p><p>…
     */
    private function callouts(string $html): string
    {
        return preg_replace_callback(
            '/<blockquote>\s*<p>\[!(NOTE|TIP|IMPORTANT|WARNING|CAUTION)\]\s*(?:<br \/>|<\/p>\s*<p>)?\s*/',
            function (array $m): string {
                $type  = strtolower($m[1]);
                $label = esc($this->calloutLabels[$type] ?? ucfirst($type));
                return '<blockquote class="callout callout-' . $type . ' alert alert-' . self::CALLOUTS[$type] . '">'
                    . '<p class="callout-title fw-bold mb-1">' . $label . '</p><p>';
            },
            $html
        );
    }

    private static function escapeText(string $text): string
    {
        return addcslashes($text, '\\[]*_`<>');
    }
}
