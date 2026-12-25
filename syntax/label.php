<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: <label type="…" icon="bi bi-…"> (inline: span) and <LABEL> (block: div)
 *
 * HTML: .badge.wi-pill.wi-pill-{type}. The template defines the colors (css/content.css).
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_label extends SyntaxBase
{
    protected $patternStart = '<(?:LABEL|label)\b.*?>(?=.*?</(?:LABEL|label)>)';
    protected $patternEnd = '</(?:LABEL|label)>';
    protected $tagAttributes = [
        'type' => [
            'type'    => 'enum',
            'values'  => ['default', 'primary', 'success', 'info', 'warning', 'danger'],
            'default' => 'default',
        ],
        'icon' => ['type' => 'string'],
    ];

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        $tag = $isBlock ? 'div' : 'span';
        $this->stack[] = $tag;

        $icon = self::iconHtml($attr['icon']);
        $renderer->doc .= '<' . $tag . $this->htmlAttributes($this->coreAttributes($attr, [
            'badge', 'wi-pill', 'wi-pill-' . $attr['type'],
        ])) . '>' . ($icon !== '' ? $icon . ' ' : '');
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        $renderer->doc .= '</' . (array_pop($this->stack) ?? 'span') . '>';
    }
}
