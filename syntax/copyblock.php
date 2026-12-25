<?php

/**
 * Bootstrap 5 Wrapper: <COPY>…</COPY> – several lines of text with a copy button
 *
 * The same rules as for <copy> (syntax/copy.php), but as a block: div.wi-copy.wi-copy-block > pre.wi-copy-text + button
 * in the top right corner. Lines and indents are kept. Paragraph mode block: the tag closes the current paragraph.
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    WinISO.pl
 */
class syntax_plugin_bs5wrapper_copyblock extends syntax_plugin_bs5wrapper_copy
{
    protected $pType = 'block';
    protected $patternStart = '<COPY\b[^>\n]*>.*?</COPY>';
    protected $element = 'pre';
    protected $wrapper = 'div';
}
