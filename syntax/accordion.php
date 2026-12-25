<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: <accordion collapsed="true"> with <panel title="…"> panels inside
 *
 * HTML: .accordion.wi-accordion with an ID (id attribute or a stable hash of the page and the tag position).
 * Panels directly inside are rendered as .accordion-item (syntax/panel.php).
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_accordion extends SyntaxBase
{
    protected $pType = 'block';
    protected $patternStart = '<accordion\b.*?>(?=.*?</accordion>)';
    protected $patternEnd = '</accordion>';
    protected $allowHeaders = true;
    protected $tagAttributes = [
        'collapsed' => ['type' => 'boolean', 'default' => false],
    ];

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        $html = $this->coreAttributes($attr, ['accordion', 'wi-accordion']);
        if ($html['id'] === null) $html['id'] = self::stableId('wi-acc-', $pos);

        self::$context[] = [
            'kind'      => 'accordion',
            'id'        => $html['id'],
            'collapsed' => (bool) $attr['collapsed'],
            'count'     => 0,
        ];
        $renderer->doc .= '<div' . $this->htmlAttributes($html) . '>';
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        array_pop(self::$context);
        $renderer->doc .= '</div>';
    }
}
