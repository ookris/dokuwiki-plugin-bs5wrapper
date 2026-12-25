<?php

use dokuwiki\Extension\SyntaxPlugin;
use dokuwiki\Parsing\Handler;

/**
 * Bootstrap 5 Wrapper: frame {{url>address width,height options|title}} (syntax of the iframe plugin)
 *
 * Options as in iframe: size (one number = height, two = width and height; units px, %, em, pt, no unit means px;
 * default 100% × 400px), noborder, noscroll, fullscreen, left, right. New: 16x9, 4x3, 21x9 or 1x1:
 * a frame with fixed proportions (.ratio of Bootstrap 5) instead of a fixed height; one number is then
 * the maximum width.
 *
 * Security: only http(s) addresses and those starting with "//" (escaped with hsc()); others (javascript:, data: etc.)
 * output just the title. The size reaches the style attribute only after a check with a regular expression.
 *
 * iframe and this component have the same pattern: never enable both.
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    WinISO.pl
 */
class syntax_plugin_bs5wrapper_iframe extends SyntaxPlugin
{
    /** Bootstrap 5 ratios (.ratio-*) */
    protected const RATIOS = ['16x9', '4x3', '21x9', '1x1'];

    /** @inheritDoc */
    public function getType()
    {
        return 'substition';
    }

    /** @inheritDoc */
    public function getSort()
    {
        // like iframe: before the regular DokuWiki image (320)
        return 305;
    }

    /** @inheritDoc */
    public function connectTo($mode)
    {
        $this->Lexer->addSpecialPattern('\{\{url>.*?\}\}', $mode, 'plugin_bs5wrapper_iframe');
    }

    /** @inheritDoc */
    public function handle($match, $state, $pos, Handler $handler)
    {
        [$target, $title] = sexplode('|', substr($match, 6, -2), 2, '');
        [$url, $params] = sexplode(' ', trim($target), 2, '');

        $opts = [
            'url'        => preg_match('#^(https?:)?//\S+$#i', $url) ? $url : '',
            'title'      => trim((string) $title),
            'width'      => '100%',
            'height'     => '400px',
            'ratio'      => '',
            'border'     => true,
            'scroll'     => true,
            'fullscreen' => false,
            'align'      => '',
        ];

        $params = (string) $params;
        if (preg_match('/\b(' . implode('|', self::RATIOS) . ')\b/', $params, $m)) {
            $opts['ratio'] = $m[1];
            $params = str_replace($m[0], '', $params);
        }
        // size as in iframe: "width,height", "widthxheight" or just the height
        if (preg_match('/\[?(\d+(?:\.\d+)?(em|%|pt|px)?)\s*(?:[,xX]\s*(\d+(?:\.\d+)?(em|%|pt|px)?))?\]?/', $params, $m)) {
            if (isset($m[3]) && $m[3] !== '') {
                $opts['width'] = $m[1] . (($m[2] ?? '') === '' ? 'px' : '');
                $opts['height'] = $m[3] . (($m[4] ?? '') === '' ? 'px' : '');
            } elseif ($opts['ratio'] !== '') {
                // frame with fixed proportions: one number is the width (the height follows from the proportions)
                $opts['width'] = $m[1] . (($m[2] ?? '') === '' ? 'px' : '');
            } else {
                $opts['height'] = $m[1] . (($m[2] ?? '') === '' ? 'px' : '');
            }
        }
        if (preg_match('/no(frame)?border/', $params)) $opts['border'] = false;
        if (preg_match('/noscroll(bars?|ing)?/', $params)) $opts['scroll'] = false;
        if (str_contains($params, 'fullscreen')) $opts['fullscreen'] = true;
        if (preg_match('/\b(left|right)\b/', $params, $m)) $opts['align'] = $m[1];

        return $opts;
    }

    /** @inheritDoc */
    public function render($format, Doku_Renderer $renderer, $data)
    {
        if ($format !== 'xhtml' || !is_array($data)) return false;

        if ($data['url'] === '') {
            $renderer->doc .= '<span class="wi-iframe-invalid">' . hsc($data['title']) . '</span>';
            return true;
        }

        $classes = ['wi-iframe'];
        if (!$data['border']) $classes[] = 'wi-iframe-noborder';
        $align = $data['align'] === 'left' ? 'wi-iframe-start' : ($data['align'] === 'right' ? 'wi-iframe-end' : '');

        $attr = [
            'src'     => $data['url'],
            // a frame always has a title (screen readers): the address when the syntax has no title
            'title'   => $data['title'] !== '' ? $data['title'] : $data['url'],
            'class'   => implode(' ', $data['ratio'] === '' && $align !== '' ? array_merge($classes, [$align]) : $classes),
            'loading' => 'lazy',
        ];
        if ($data['ratio'] === '') {
            $attr['style'] = 'width:' . $data['width'] . ';height:' . $data['height'];
        }
        if (!$data['scroll']) $attr['scrolling'] = 'no';

        $html = '<iframe' . $this->attributes($attr) . ($data['fullscreen'] ? ' allowfullscreen' : '') . '></iframe>';
        if ($data['ratio'] !== '') {
            $html = '<span class="ratio ratio-' . $data['ratio'] . ' wi-iframe-ratio' . ($align !== '' ? ' ' . $align : '')
                . '" style="max-width:' . $data['width'] . '">' . $html . '</span>';
        }
        $renderer->doc .= $html;
        return true;
    }

    /**
     * Escaped HTML attributes (null skips the attribute)
     *
     * @param array<string, ?string> $attr
     */
    protected function attributes(array $attr): string
    {
        $html = '';
        foreach ($attr as $name => $value) {
            if ($value === null) continue;
            $html .= ' ' . $name . '="' . hsc($value) . '"';
        }
        return $html;
    }
}
