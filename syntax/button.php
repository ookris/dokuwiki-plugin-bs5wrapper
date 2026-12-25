<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: <button type="…" size="lg|sm|xs" icon="bi bi-…" block="true" disabled="true">[[link]]</button>
 * (also <btn>)
 *
 * PHP adds the classes to the first link in the content: a.btn.btn-{type}.wi-btn (default → btn-outline-secondary,
 * xs → btn-sm, block → d-block w-100). Content without a link: span.btn (looks like a button, no action).
 * The collapse and modal attributes of bootswrapper are gone together with the <collapse> and <modal> components.
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_button extends SyntaxBase
{
    protected $patternStart = '<(?:btn|button)\b.*?>(?=.*?</(?:btn|button)>)';
    protected $patternEnd = '</(?:btn|button)>';
    protected $tagAttributes = [
        'type'     => [
            'type'    => 'enum',
            'values'  => ['default', 'primary', 'success', 'info', 'warning', 'danger', 'link'],
            'default' => 'default',
        ],
        'size'     => ['type' => 'enum', 'values' => ['lg', 'sm', 'xs']],
        'icon'     => ['type' => 'string'],
        'block'    => ['type' => 'boolean', 'default' => false],
        'disabled' => ['type' => 'boolean', 'default' => false],
    ];

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        // the content is rendered after this call; the closing tag changes the HTML from this place on
        $this->stack[] = ['offset' => strlen($renderer->doc), 'attr' => $attr];
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        $state = array_pop($this->stack);
        if ($state === null) return;

        $attr = $state['attr'];
        $inner = substr($renderer->doc, $state['offset']);
        $renderer->doc = substr($renderer->doc, 0, $state['offset']);

        $classes = ['btn', $attr['type'] === 'default' ? 'btn-outline-secondary' : 'btn-' . $attr['type'], 'wi-btn'];
        if ($attr['size'] !== null) $classes[] = $attr['size'] === 'xs' ? 'btn-sm' : 'btn-' . $attr['size'];
        if ($attr['block']) array_push($classes, 'd-block', 'w-100');
        if ($attr['disabled']) $classes[] = 'disabled';
        // id, lang and dir of the tag; classes from the class attribute after the button classes
        $core = $this->coreAttributes($attr, $classes);
        $classes = $core['class'];
        unset($core['class']);

        $icon = self::iconHtml($attr['icon']);
        if ($icon !== '') $icon .= ' ';

        if (preg_match('/<a\b[^>]*>/', $inner, $m, PREG_OFFSET_CAPTURE)) {
            $tag = self::addClassToTag($m[0][0], $classes);
            $extra = $this->htmlAttributes($core);
            if ($attr['disabled']) $extra .= ' aria-disabled="true" tabindex="-1"';
            if ($extra !== '') $tag = substr($tag, 0, -1) . $extra . '>';
            $inner = substr_replace($inner, $tag . $icon, $m[0][1], strlen($m[0][0]));
            $renderer->doc .= $inner;
            return;
        }

        $renderer->doc .= '<span' . $this->htmlAttributes(['class' => $classes] + $core) . '>' . $icon . $inner . '</span>';
    }
}
