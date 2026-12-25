<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: <tooltip placement="auto|top|bottom|left|right" title="…" html="true">text</tooltip>
 *
 * HTML: span.wi-tooltip[data-bs-toggle=tooltip][data-bs-placement][title][tabindex=0]; script.js starts
 * bootstrap.Tooltip. Without JS the plain browser tooltip from the title attribute remains. tabindex: the tooltip also
 * appears when reached with the Tab key (recommended by Bootstrap for elements that are not focusable).
 *
 * The title is plain text. With html="true" it passes the wiki parser, without the surrounding <p>,
 * and Bootstrap shows it as HTML (after its own filter of allowed tags).
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_tooltip extends SyntaxBase
{
    protected $patternStart = '<tooltip\b.*?>(?=.*?</tooltip>)';
    protected $patternEnd = '</tooltip>';
    protected $tagAttributes = [
        'placement' => [
            'type'    => 'enum',
            'values'  => ['top', 'bottom', 'left', 'right', 'auto'],
            'default' => 'top',
        ],
        'title'     => ['type' => 'string', 'default' => ''],
        'html'      => ['type' => 'boolean', 'default' => false],
    ];

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        $title = (string) $attr['title'];
        if ($attr['html'] && $title !== '') {
            $info = [];
            $title = trim(p_render('xhtml', p_get_instructions($title), $info));
            $title = trim(preg_replace('#^<p>\s*(.*?)\s*</p>$#s', '$1', $title));
        }

        $html = $this->coreAttributes($attr, ['wi-tooltip']);
        $html += [
            'data-bs-toggle'    => 'tooltip',
            'data-bs-placement' => $attr['placement'],
            'data-bs-html'      => $attr['html'] ? 'true' : null,
            'title'             => $title,
            'tabindex'          => '0',
        ];
        $renderer->doc .= '<span' . $this->htmlAttributes($html) . '>';
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        $renderer->doc .= '</span>';
    }
}
