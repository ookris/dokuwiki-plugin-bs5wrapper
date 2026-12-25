<?php

/**
 * Bootstrap 5 Wrapper: <row>, another name for <grid>
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_row extends syntax_plugin_bs5wrapper_grid
{
    protected $patternStart = '<row>';
    protected $patternEnd = '</row>';
}
