<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: <panel type="…" title="…" subtitle="…" footer="…" icon="bi bi-…" no-body="true" level="2–6">
 *
 * level: heading level of the title (default 4 as in bootswrapper). Below a "== … ==" section (h2) a panel with level="3"
 * keeps the heading order for screen readers. The look of the title does not depend on the level (class).
 *
 * Regular panel: .card.wi-card.wi-card-{type} > .card-header / .card-body / .card-footer.
 * Panel directly inside <accordion>: .accordion-item with the button .accordion-button and the content
 * .accordion-collapse (the first one open unless <accordion collapsed="true">).
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_panel extends SyntaxBase
{
    public const TYPES = ['default', 'primary', 'success', 'info', 'warning', 'danger'];

    protected $pType = 'stack';
    protected $patternStart = '<panel\b.*?>(?=.*?</panel>)';
    protected $patternEnd = '</panel>';
    protected $allowHeaders = true;
    protected $tagAttributes = [
        'type'     => ['type' => 'enum', 'values' => self::TYPES, 'default' => 'default'],
        'title'    => ['type' => 'string'],
        'subtitle' => ['type' => 'string'],
        'footer'   => ['type' => 'string'],
        'icon'     => ['type' => 'string'],
        'no-body'  => ['type' => 'boolean', 'default' => false],
        'level'    => ['type' => 'integer', 'values' => [2, 3, 4, 5, 6], 'default' => 4],
    ];

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        $title = (string) ($attr['title'] ?? '');
        $secClass = $renderer->startSectionEdit($pos, [
            'target' => 'plugin_bs5wrapper_panel',
            'name'   => $title !== '' ? $title : 'Panel',
        ]);

        $parent = end(self::$context);
        if (is_array($parent) && $parent['kind'] === 'accordion') {
            $this->enterAccordionItem($renderer, $attr, $secClass, $parent);
            return;
        }

        self::$context[] = ['kind' => 'panel'];
        $this->stack[] = ['item' => false, 'body' => !$attr['no-body'], 'footer' => $attr['footer']];

        $html = '<div' . $this->htmlAttributes($this->coreAttributes($attr, [
            'card', 'wi-card', 'wi-card-' . $attr['type'], $secClass,
        ])) . '>';

        if ($title !== '' || ($attr['subtitle'] ?? '') !== '') {
            $html .= '<div class="card-header">';
            if ($title !== '') {
                $icon = self::iconHtml($attr['icon']);
                $h = 'h' . (int) $attr['level'];
                $html .= '<' . $h . ' class="card-title">' . ($icon !== '' ? $icon . ' ' : '') . hsc($title) . '</' . $h . '>';
            }
            if (($attr['subtitle'] ?? '') !== '') {
                $html .= '<div class="card-subtitle">' . hsc($attr['subtitle']) . '</div>';
            }
            $html .= '</div>';
        }
        if (!$attr['no-body']) $html .= '<div class="card-body">';

        $renderer->doc .= $html;
    }

    /**
     * Panel as an accordion item (Bootstrap 5: collapse with data-bs-parent, only one open)
     *
     * @param array $parent accordion context: id, collapsed, count (item counter)
     */
    protected function enterAccordionItem(Doku_Renderer $renderer, array $attr, string $secClass, array $parent): void
    {
        $index = count(self::$context) - 1;
        $number = ++self::$context[$index]['count'];
        $open = ($number === 1 && !$parent['collapsed']);
        $collapseId = $parent['id'] . '-' . $number;

        self::$context[] = ['kind' => 'item'];
        $this->stack[] = ['item' => true, 'body' => !$attr['no-body'], 'footer' => $attr['footer']];

        $title = (string) ($attr['title'] ?? '');
        if ($title === '') $title = $this->getLang('untitled');
        $icon = self::iconHtml($attr['icon']);
        $subtitle = ($attr['subtitle'] ?? '') !== ''
            ? ' <span class="wi-accordion-subtitle">' . hsc($attr['subtitle']) . '</span>' : '';

        $html = '<div' . $this->htmlAttributes($this->coreAttributes($attr, [
            'accordion-item', 'wi-accordion-item', 'wi-card-' . $attr['type'],
        ])) . '>';
        // class sectionedit on the header: the core script (page.js, sectionHighlight) looks for it among the siblings
        // of the edit button, which is inside the item
        $h = 'h' . (int) $attr['level'];
        $html .= '<' . $h . ' class="accordion-header ' . $secClass . '">'
            . '<button' . $this->htmlAttributes([
                'class'          => ['accordion-button', $open ? '' : 'collapsed'],
                'type'           => 'button',
                'data-bs-toggle' => 'collapse',
                'data-bs-target' => '#' . $collapseId,
                'aria-expanded'  => $open ? 'true' : 'false',
                'aria-controls'  => $collapseId,
            ]) . '>'
            . ($icon !== '' ? $icon . ' ' : '') . '<span>' . hsc($title) . $subtitle . '</span>'
            . '</button></' . $h . '>';
        $html .= '<div' . $this->htmlAttributes([
            'id'             => $collapseId,
            'class'          => ['accordion-collapse', 'collapse', $open ? 'show' : ''],
            'data-bs-parent' => '#' . $parent['id'],
        ]) . '>';
        if (!$attr['no-body']) $html .= '<div class="accordion-body">';

        $renderer->doc .= $html;
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        $state = array_pop($this->stack) ?? ['item' => false, 'body' => true, 'footer' => null];
        array_pop(self::$context);

        $footer = ($state['footer'] ?? '') !== '' ? hsc($state['footer']) : '';
        $html = '';

        if ($state['item']) {
            // footer inside the item content: the accordion button collapses it together with the content
            if ($footer !== '') $html .= '<div class="wi-accordion-footer">' . $footer . '</div>';
            if ($state['body']) $html .= '</div>';
            $html .= '</div>'; // .accordion-collapse
            $renderer->doc .= $html;
            // section edit button inside the item, so that accordion items are siblings
            $renderer->finishSectionEdit($pos + strlen($match));
            $renderer->doc .= '</div>';
            return;
        }

        if ($state['body']) $html .= '</div>';
        if ($footer !== '') $html .= '<div class="card-footer">' . $footer . '</div>';
        $html .= '</div>';
        $renderer->doc .= $html;
        $renderer->finishSectionEdit($pos + strlen($match));
    }
}
