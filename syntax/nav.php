<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: <nav type="pills|tabs" stacked="true" justified="true"> with a list of wiki links inside
 *
 * PHP changes the HTML of the core list: the first list ul.nav.nav-{type} (stacked → flex-column,
 * justified → nav-justified), level 1 items li.nav-item, links a.nav-link, without the div.li wrapper. Nested lists
 * (dropdown menus in bootswrapper) are not supported. The template marks the current page (aria-current="page"),
 * because the sidebar HTML is shared by all pages.
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_nav extends SyntaxBase
{
    protected $pType = 'block';
    protected $patternStart = '<nav\b.*?>(?=.*?</nav>)';
    protected $patternEnd = '</nav>';
    protected $tagAttributes = [
        'type'      => ['type' => 'enum', 'values' => ['tabs', 'pills'], 'default' => 'pills'],
        'stacked'   => ['type' => 'boolean', 'default' => false],
        'justified' => ['type' => 'boolean', 'default' => false],
    ];

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        $renderer->doc .= '<div' . $this->htmlAttributes($this->coreAttributes($attr, ['wi-nav'])) . '>';
        $this->stack[] = ['offset' => strlen($renderer->doc), 'attr' => $attr];
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        $state = array_pop($this->stack);
        if ($state !== null) {
            $inner = substr($renderer->doc, $state['offset']);
            $renderer->doc = substr($renderer->doc, 0, $state['offset']) . self::navList($inner, $state['attr']);
        }
        $renderer->doc .= '</div>';
    }

    /**
     * Bootstrap 5 navigation classes in the HTML of a DokuWiki list
     *
     * Core: <ul><li class="level1"><div class="li"><a href=… class="wikilink1" …>…</a></div></li>…</ul>
     */
    protected static function navList(string $html, array $attr): string
    {
        $classes = ['nav', 'nav-' . $attr['type']];
        if ($attr['stacked']) $classes[] = 'flex-column';
        if ($attr['justified']) $classes[] = 'nav-justified';

        $steps = [
            static fn($h) => preg_replace('/<ul>/', '<ul class="' . implode(' ', $classes) . '">', $h, 1),
            static fn($h) => preg_replace('/<li class="level1( node)?">/', '<li class="level1$1 nav-item">', $h),
            // wrapper of the item content (only when it contains no blocks)
            static fn($h) => preg_replace('#<div class="li">((?:(?!</?div\b).)*)</div>#s', '$1', $h),
            static fn($h) => preg_replace_callback(
                '/<a\b[^>]*>/',
                static fn($m) => self::addClassToTag($m[0], ['nav-link']),
                $h
            ),
        ];
        $result = $html;
        foreach ($steps as $step) {
            $result = $step($result);
            // PCRE error (e.g. backtrack limit with a very long list): unchanged HTML instead of an empty list
            if ($result === null) return $html;
        }
        return $result;
    }
}
