<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: <callout type="…" title="…" icon="true|bi bi-…" color="…">
 *
 * HTML: .wi-callout.wi-callout-{type} (flex) > icon .wi-callout-icon + .wi-callout-body (title .wi-callout-title, content).
 * icon="true" chooses a Bootstrap Icon by type. The types question and tip are variants of primary and warning
 * with their own icon, as in bootswrapper.
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_callout extends SyntaxBase
{
    /** Icon for icon="true" and the type used to display the callout */
    protected const AUTO = [
        'default'  => ['default', 'bi-info-circle'],
        'primary'  => ['primary', 'bi-exclamation-circle'],
        'success'  => ['success', 'bi-check-circle'],
        'info'     => ['info', 'bi-info-circle'],
        'warning'  => ['warning', 'bi-exclamation-triangle'],
        'danger'   => ['danger', 'bi-dash-circle'],
        'question' => ['primary', 'bi-question-circle'],
        'tip'      => ['warning', 'bi-lightbulb'],
    ];

    /** Color of the border and the icon: #rgb, #rrggbb(aa), a color name or rgb()/rgba() */
    protected const COLOR_PATTERN = '/^(#[0-9a-fA-F]{3,8}|[a-zA-Z]{3,20}|rgba?\(\s*[\d.%\s,\/]+\))$/';

    protected $pType = 'stack';
    protected $patternStart = '<callout\b.*?>(?=.*?</callout>)';
    protected $patternEnd = '</callout>';
    protected $allowHeaders = true;
    protected $tagAttributes = [
        'type'  => [
            'type'    => 'enum',
            'values'  => ['default', 'primary', 'success', 'info', 'warning', 'danger', 'question', 'tip'],
            'default' => 'default',
        ],
        'title' => ['type' => 'string'],
        'color' => ['type' => 'string'],
        'icon'  => ['type' => 'string'],
    ];

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        [$type, $autoIcon] = self::AUTO[$attr['type']];

        $icon = '';
        if (strtolower((string) $attr['icon']) === 'true') {
            $icon = self::iconHtml('bi ' . $autoIcon, ['wi-callout-icon']);
        } elseif ($attr['icon'] !== null) {
            $icon = self::iconHtml($attr['icon'], ['wi-callout-icon']);
        }

        $html = $this->coreAttributes($attr, ['wi-callout', 'wi-callout-' . $type]);
        $color = $attr['color'];
        if ($color !== null) {
            if (preg_match(self::COLOR_PATTERN, $color)) {
                $html['style'] = '--wi-callout-color:' . $color;
            } else {
                $this->previewMsg(sprintf('Invalid value (<code>%s</code>) for <code>color</code> attribute', hsc($color)), 2);
            }
        }

        $out = '<div' . $this->htmlAttributes($html) . '>' . $icon . '<div class="wi-callout-body">';
        if (($attr['title'] ?? '') !== '') {
            $out .= '<h4 class="wi-callout-title">' . hsc($attr['title']) . '</h4>';
        }
        $renderer->doc .= $out;
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        $renderer->doc .= '</div></div>';
    }
}
