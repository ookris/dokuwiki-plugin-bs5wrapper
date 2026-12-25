<?php

use dokuwiki\plugin\bs5wrapper\SyntaxBase;

/**
 * Bootstrap 5 Wrapper: inline <text type="…" size="small|…" background="…" transform="…"> (span)
 *
 * The block <TEXT align="…"> is a separate component (syntax/textblock.php) with the paragraph mode block.
 *
 * Bootstrap 5.3 classes: text color .text-{type}-emphasis (dark shades with a contrast of at least 4.5:1;
 * .text-warning has about 2:1 on white), muted → .text-body-secondary, background .text-bg-{background}
 * (background with a matching text color, like .bg-* in Bootstrap 3).
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
class syntax_plugin_bs5wrapper_text extends SyntaxBase
{
    /** align → Bootstrap 5 class (justify has no counterpart in Bootstrap 5, the style comes from the template) */
    protected const ALIGN = [
        'left'    => 'text-start',
        'center'  => 'text-center',
        'right'   => 'text-end',
        'justify' => 'wi-text-justify',
        'nowrap'  => 'text-nowrap',
    ];

    /** size: a CSS size (e.g. 0.9em, 14px, 120%) or a keyword */
    protected const SIZE_PATTERN = '/^(\d+(\.\d+)?(px|em|rem|%|pt)|(xx?-)?(small|large)|smaller|larger|medium)$/';

    protected $patternStart = '<text\b.*?>(?=.*?</text>)';
    protected $patternEnd = '</text>';
    protected $tagAttributes = [
        'type'       => ['type' => 'enum', 'values' => ['muted', 'primary', 'success', 'info', 'warning', 'danger']],
        'size'       => ['type' => 'string'],
        'background' => ['type' => 'enum', 'values' => ['primary', 'success', 'info', 'warning', 'danger']],
        'align'      => ['type' => 'enum', 'values' => ['left', 'center', 'right', 'justify', 'nowrap']],
        'transform'  => ['type' => 'enum', 'values' => ['lowercase', 'uppercase', 'capitalize']],
    ];

    /** @var string HTML element */
    protected $element = 'span';

    /** @inheritDoc */
    protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void
    {
        $classes = ['wi-text'];
        $style = null;

        if ($attr['type'] !== null) {
            $classes[] = $attr['type'] === 'muted' ? 'text-body-secondary' : 'text-' . $attr['type'] . '-emphasis';
        }
        if ($attr['background'] !== null) $classes[] = 'text-bg-' . $attr['background'];
        if ($attr['transform'] !== null) $classes[] = 'text-' . $attr['transform'];

        if ($attr['align'] !== null) {
            // as in bootswrapper: alignment only in a <TEXT> block
            if ($this->element === 'div') {
                $classes[] = self::ALIGN[$attr['align']];
            } else {
                $this->previewMsg('<code>align</code> works only in the block form <code>&lt;TEXT&gt;</code>', 2);
            }
        }

        $size = $attr['size'];
        if ($size !== null) {
            if (strtolower($size) === 'small') {
                $classes[] = 'small';
            } elseif (preg_match(self::SIZE_PATTERN, strtolower($size))) {
                $style = 'font-size:' . strtolower($size);
            } else {
                $this->previewMsg(sprintf('Invalid value (<code>%s</code>) for <code>size</code> attribute', hsc($size)), 2);
            }
        }

        $html = $this->coreAttributes($attr, $classes);
        $html['style'] = $style;
        $renderer->doc .= '<' . $this->element . $this->htmlAttributes($html) . '>';
    }

    /** @inheritDoc */
    protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void
    {
        $renderer->doc .= '</' . $this->element . '>';
    }
}
