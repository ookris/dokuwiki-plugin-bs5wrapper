<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: <tabs> with <tab title="…" icon="bi bi-…"> items
 *
 * Example:
 *   <tabs>
 *   <tab title="Windows">…</tab>
 *   <tab title="Linux">…</tab>
 *   </tabs>
 *
 * HTML: div.wi-tabs > ul.nav.nav-tabs[role=tablist] with Bootstrap 5 buttons (data-bs-toggle="tab"; left and right
 * arrow keys, Home and End switch the tabs) + div.tab-content > div.tab-pane (syntax/tab.php).
 * The first tab is open. Tab titles are known only after the content is rendered, so the closing </tabs> inserts the list
 * of buttons at the place remembered at the opening (like the caption in syntax/figure.php).
 * Without JS and in print all tabs are visible one below the other, each with its title (all.css).
 * A link to a place in a closed tab (#anchor, table of contents) opens it (script.js).
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    WinISO.pl
 */
class syntax_plugin_bs5wrapper_tabs extends SyntaxBase
{
    protected $pType = 'block';
    protected $patternStart = '<tabs\b.*?>(?=.*?</tabs>)';
    protected $patternEnd = '</tabs>';
    protected $allowHeaders = true;

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        $html = $this->coreAttributes($attr, ['wi-tabs']);
        if ($html['id'] === null) $html['id'] = self::stableId('wi-tabs-', $pos);

        $renderer->doc .= '<div' . $this->htmlAttributes($html) . '>';
        self::$context[] = ['kind' => 'tabs', 'id' => $html['id'], 'tabs' => [], 'nav' => strlen($renderer->doc)];
        $renderer->doc .= '<div class="tab-content wi-tabs-content">';
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        $context = array_pop(self::$context);
        $renderer->doc .= '</div></div>';
        if (!is_array($context) || $context['kind'] !== 'tabs' || $context['tabs'] === []) return;

        $nav = '<ul class="nav nav-tabs wi-tabs-nav" role="tablist">';
        foreach ($context['tabs'] as $i => $tab) {
            $active = $i === 0;
            $nav .= '<li class="nav-item" role="presentation"><button' . $this->htmlAttributes([
                'class'          => ['nav-link', $active ? 'active' : ''],
                'id'             => $tab['id'] . '-tab',
                'type'           => 'button',
                'role'           => 'tab',
                'data-bs-toggle' => 'tab',
                'data-bs-target' => '#' . $tab['id'],
                'aria-controls'  => $tab['id'],
                'aria-selected'  => $active ? 'true' : 'false',
                // one button in the Tab order, the others with arrow keys (Bootstrap does the same after switching)
                'tabindex'       => $active ? null : '-1',
            ]) . '>' . $tab['label'] . '</button></li>';
        }
        $nav .= '</ul>';
        $renderer->doc = substr($renderer->doc, 0, $context['nav']) . $nav . substr($renderer->doc, $context['nav']);
    }
}
