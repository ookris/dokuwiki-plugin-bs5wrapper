<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: list of steps <steps type="…">
 *
 * A regular ordered wiki list inside, e.g.:
 *   <steps>
 *     - Download the file.
 *     - Run the installer.
 *   </steps>
 * HTML: div.wi-steps.wi-steps-{type} > ol (core list) with numbers in circles and a line between the steps (all.css).
 * The list gets role="list": with list-style: none Safari with VoiceOver does not announce it as a list. The numbers in
 * circles are decorative (screen readers announce the item number). Without CSS and in print it is a plain ordered list.
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    WinISO.pl
 */
class syntax_plugin_bs5wrapper_steps extends SyntaxBase
{
    public const TYPES = ['primary', 'default', 'success', 'info', 'warning', 'danger'];

    protected $pType = 'block';
    protected $patternStart = '<steps\b.*?>(?=.*?</steps>)';
    protected $patternEnd = '</steps>';
    protected $tagAttributes = [
        'type' => ['type' => 'enum', 'values' => self::TYPES, 'default' => 'primary'],
    ];

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        $renderer->doc .= '<div' . $this->htmlAttributes($this->coreAttributes($attr, [
            'wi-steps', 'wi-steps-' . $attr['type'],
        ])) . '>';
        $this->stack[] = strlen($renderer->doc);
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        $start = array_pop($this->stack);
        if ($start !== null) {
            // first ordered list inside (core list: <ol> without attributes)
            $inner = preg_replace('/<ol>/', '<ol role="list">', substr($renderer->doc, $start), 1);
            $renderer->doc = substr($renderer->doc, 0, $start) . $inner;
        }
        $renderer->doc .= '</div>';
    }
}
