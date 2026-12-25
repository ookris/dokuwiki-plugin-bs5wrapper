<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: <grid> with <col …> columns inside (grid row .row.wi-grid)
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_grid extends SyntaxBase
{
    protected $pType = 'block';
    protected $patternStart = '<grid>';
    protected $patternEnd = '</grid>';
    protected $allowHeaders = true;
    protected $acceptsAttributes = false;

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        $renderer->doc .= '<div class="row wi-grid">';
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        $renderer->doc .= '</div>';
    }
}
