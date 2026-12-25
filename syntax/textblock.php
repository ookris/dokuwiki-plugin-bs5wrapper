<?php

/**
 * Bootstrap 5 Wrapper: <TEXT align="…" size="…" type="…"> as a block (div)
 *
 * The same attributes as <text> (syntax/text.php). Paragraph mode block: the tag closes the current paragraph and
 * content on a single line (e.g. an image with a link or a button) does not get its own <p>.
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_textblock extends syntax_plugin_bs5wrapper_text
{
    protected $pType = 'block';
    protected $patternStart = '<TEXT\b.*?>(?=.*?</TEXT>)';
    protected $patternEnd = '</TEXT>';
    protected $allowHeaders = true;
    protected $element = 'div';
}
