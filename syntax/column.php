<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: <col xs|sm|md|lg="1…12"> in <grid>
 *
 * The same class names as in Bootstrap 3 (col-sm-N, col-md-N, col-lg-N), xs → col-N (Bootstrap 5 has no xs prefix).
 * Without attributes a column takes the whole row (.row > * in Bootstrap 5).
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_column extends SyntaxBase
{
    protected const SIZES = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];

    protected $pType = 'block';
    protected $patternStart = '<col\b.*?>(?=.*?</col>)';
    protected $patternEnd = '</col>';
    protected $allowHeaders = true;
    protected $tagAttributes = [
        'lg' => ['type' => 'integer', 'values' => self::SIZES],
        'md' => ['type' => 'integer', 'values' => self::SIZES],
        'sm' => ['type' => 'integer', 'values' => self::SIZES],
        'xs' => ['type' => 'integer', 'values' => self::SIZES],
    ];

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        $classes = ['wi-col'];
        foreach (['xs' => 'col-', 'sm' => 'col-sm-', 'md' => 'col-md-', 'lg' => 'col-lg-'] as $size => $prefix) {
            if ($attr[$size] !== null) $classes[] = $prefix . $attr[$size];
        }
        $renderer->doc .= '<div' . $this->htmlAttributes($this->coreAttributes($attr, $classes)) . '>';
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        $renderer->doc .= '</div>';
    }
}
