<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: a single tab <tab title="…" icon="bi bi-…"> in <tabs>
 *
 * HTML: div.tab-pane.wi-tab-pane[role=tabpanel] with the title div.wi-tab-title (visible only without JS and in print).
 * The optional id attribute is the ID of the tab, so a link [[#id]] opens it (script.js).
 * Outside of <tabs>: a regular block with a title (and a message in the preview).
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    WinISO.pl
 */
class syntax_plugin_bs5wrapper_tab extends SyntaxBase
{
    protected $pType = 'stack';
    protected $patternStart = '<tab\b.*?>(?=.*?</tab>)';
    protected $patternEnd = '</tab>';
    protected $allowHeaders = true;
    protected $tagAttributes = [
        'title' => ['type' => 'string'],
        'icon'  => ['type' => 'string'],
    ];

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        $title = (string) ($attr['title'] ?? '');
        if ($title === '') $title = $this->getLang('untitled');
        $icon = self::iconHtml($attr['icon']);
        $label = ($icon !== '' ? $icon . ' ' : '') . '<span>' . hsc($title) . '</span>';

        $index = array_key_last(self::$context);
        $parent = $index === null ? null : self::$context[$index];
        $html = $this->coreAttributes($attr, ['wi-tab-pane']);

        if (!is_array($parent) || $parent['kind'] !== 'tabs') {
            $this->previewMsg('<code>&lt;tab&gt;</code> outside <code>&lt;tabs&gt;</code>', 2);
            self::$context[] = ['kind' => 'tab'];
            $renderer->doc .= '<div' . $this->htmlAttributes($html) . '>'
                . '<div class="wi-tab-title wi-tab-title-visible">' . $label . '</div>';
            return;
        }

        $number = count($parent['tabs']) + 1;
        $id = $html['id'] ?? $parent['id'] . '-' . $number;
        self::$context[$index]['tabs'][] = ['id' => $id, 'label' => $label];
        self::$context[] = ['kind' => 'tab'];

        $active = $number === 1;
        $html['id'] = $id;
        $html['class'] = array_merge(['tab-pane', $active ? 'active' : ''], $html['class']);
        $html['role'] = 'tabpanel';
        $html['aria-labelledby'] = $id . '-tab';
        $html['tabindex'] = '0';
        $renderer->doc .= '<div' . $this->htmlAttributes($html) . '>'
            . '<div class="wi-tab-title">' . $label . '</div>';
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        array_pop(self::$context);
        $renderer->doc .= '</div>';
    }
}
