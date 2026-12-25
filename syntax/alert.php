<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: <alert type="…" dismiss="true" icon="bi bi-…"> (also <ALERT>)
 *
 * HTML: .alert.alert-{type}.wi-alert > icon .wi-alert-icon + .wi-alert-body; with dismiss="true" the classes
 * .alert-dismissible.fade.show and the button .btn-close[data-bs-dismiss=alert] (Bootstrap 5).
 * No role="alert": page content is not a live message (screen readers would announce it when the page loads).
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_alert extends SyntaxBase
{
    protected $pType = 'stack';
    protected $patternStart = '<(?:ALERT|alert)\b.*?>(?=.*?</(?:ALERT|alert)>)';
    protected $patternEnd = '</(?:ALERT|alert)>';
    protected $allowHeaders = true;
    protected $tagAttributes = [
        'type'    => ['type' => 'enum', 'values' => ['success', 'info', 'warning', 'danger'], 'default' => 'info'],
        'dismiss' => ['type' => 'boolean', 'default' => false],
        'icon'    => ['type' => 'string'],
    ];

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        $classes = ['alert', 'alert-' . $attr['type'], 'wi-alert'];
        if ($attr['dismiss']) array_push($classes, 'alert-dismissible', 'fade', 'show');

        $html = '<div' . $this->htmlAttributes($this->coreAttributes($attr, $classes)) . '>';
        $html .= self::iconHtml($attr['icon'], ['wi-alert-icon']);
        $html .= '<div class="wi-alert-body">';
        $this->stack[] = (bool) $attr['dismiss'];

        $renderer->doc .= $html;
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        $html = '</div>';
        if (array_pop($this->stack)) {
            $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="'
                . hsc($this->getLang('close')) . '"></button>';
        }
        $renderer->doc .= $html . '</div>';
    }
}
