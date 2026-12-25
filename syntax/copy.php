<?php

use dokuwiki\Parsing\Handler;
use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: <copy>text</copy> – text with a button that copies it to the clipboard
 *
 * For checksums, commands, keys etc.:
 *   **SHA1:** <copy>89cd64e884eaa7660e34180ec2d70bfbedac864c</copy>
 * The content is plain text: the wiki parser does not process it, so //, ** or \\ in a command stay literal
 * (as in <code>), and the clipboard receives exactly what is visible.
 *
 * HTML: span.wi-copy > span.wi-copy-text + button.wi-copy-btn (clipboard icon on the right). script.js handles the button
 * (Clipboard API, otherwise a selection and the copy command); after copying the icon changes to a check mark and screen
 * readers announce it. Without JS the button is hidden (all.css) and the text can be selected as usual.
 * Block version <COPY> (several lines): syntax/copyblock.php.
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    WinISO.pl
 */
class syntax_plugin_bs5wrapper_copy extends SyntaxBase
{
    protected $patternStart = '<copy\b[^>\n]*>.*?</copy>';
    protected $patternEnd = '';

    /** @var string text element: inline span, block pre */
    protected $element = 'span';

    /** @var string outer element */
    protected $wrapper = 'span';

    /** @inheritDoc */
    public function getType()
    {
        // substitution (like an image or a link): allowed in paragraphs, tables, lists and components
        return 'substition';
    }

    /** @inheritDoc */
    public function getAllowedTypes()
    {
        return [];
    }

    /** @inheritDoc */
    public function connectTo($mode)
    {
        $this->Lexer->addSpecialPattern($this->patternStart, $mode, $this->modeName());
    }

    /** @inheritDoc */
    public function postConnect()
    {
    }

    /** @inheritDoc */
    public function handle($match, $state, $pos, Handler $handler)
    {
        if ($state !== DOKU_LEXER_SPECIAL) return false;
        $open = strpos($match, '>');
        $close = strrpos($match, '</');
        [$tag, $attributes] = $this->parseTag(substr($match, 0, $open + 1));
        $text = substr($match, $open + 1, $close - $open - 1);
        // inline: no spaces at the edges; block: no empty lines at the beginning and end (indents stay)
        $text = $this->element === 'span' ? trim($text) : trim($text, "\r\n");
        return [$state, $tag, $pos, $this->checkAttributes($attributes), $text];
    }

    /** @inheritDoc */
    public function render($format, Doku_Renderer $renderer, $data)
    {
        if (!is_array($data) || ($data[0] ?? null) !== DOKU_LEXER_SPECIAL) return false;
        if ($format === 'metadata') {
            self::recordIcons($renderer, $data[3]);
            // copyable text is part of the page content (page description, search)
            $renderer->cdata((string) $data[4]);
            return true;
        }
        if ($format !== 'xhtml') return false;

        $attr = $this->withDefaults((array) $data[3]);
        $text = (string) $data[4];
        $label = $this->getLang('copy');
        $wrapper = $this->htmlAttributes($this->coreAttributes($attr, [
            'wi-copy', $this->element === 'span' ? '' : 'wi-copy-block',
        ]));

        $renderer->doc .= '<' . $this->wrapper . $wrapper . '>'
            . '<' . $this->element . ' class="wi-copy-text">' . hsc($text) . '</' . $this->element . '>'
            . '<button type="button" class="wi-copy-btn" title="' . hsc($label) . '"'
            . ' data-wi-copied="' . hsc($this->getLang('copied')) . '">'
            . '<i class="bi bi-clipboard" aria-hidden="true"></i>'
            . '<span class="visually-hidden">' . hsc($label) . '</span></button>'
            . '</' . $this->wrapper . '>';
        return true;
    }

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
    }
}
