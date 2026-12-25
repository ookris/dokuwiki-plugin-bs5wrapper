<?php

use dokuwiki\Extension\SyntaxPlugin;
use dokuwiki\File\MediaResolver;
use dokuwiki\Parsing\Handler;
use dokuwiki\Parsing\ParserMode\Media;

/**
 * Bootstrap 5 Wrapper: image with a caption [{{image?200|caption}}] (syntax of the imagebox plugin)
 *
 * Alignment, size and linking (?direct, ?nolink, ?linkonly) as in a regular DokuWiki image: space before the file name
 * = right, after the name = left, on both sides = center. The caption may contain wiki formatting.
 *
 * HTML: figure.figure.wi-figure(.float-end|.float-start|.wi-figure-center) > a > img.figure-img
 * + figcaption.figure-caption. CSS defines the width of the caption and the zoom icon is inside the image link
 * (a single link). The caption is also the alternative text of the image.
 *
 * imagebox and this component have the same pattern: never enable both.
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    WinISO.pl
 */
class syntax_plugin_bs5wrapper_figure extends SyntaxPlugin
{
    /** @var array<int, array> stack of open captions: [length of $doc at the opening, image data] */
    protected $stack = [];

    /** @inheritDoc */
    public function getType()
    {
        return 'protected';
    }

    /** @inheritDoc */
    public function getAllowedTypes()
    {
        return ['substition', 'protected', 'disabled', 'formatting'];
    }

    /** @inheritDoc */
    public function getPType()
    {
        return 'block';
    }

    /** @inheritDoc */
    public function getSort()
    {
        // like imagebox: before the regular DokuWiki image (320)
        return 315;
    }

    /** @inheritDoc */
    public function connectTo($mode)
    {
        $this->Lexer->addEntryPattern('\[\{\{[^\|\}]+\|*(?=[^\}]*\}\}\])', $mode, 'plugin_bs5wrapper_figure');
    }

    /** @inheritDoc */
    public function postConnect()
    {
        $this->Lexer->addExitPattern('\}\}\]', 'plugin_bs5wrapper_figure');
    }

    /** @inheritDoc */
    public function handle($match, $state, $pos, Handler $handler)
    {
        switch ($state) {
            case DOKU_LEXER_ENTER:
                // "[{{ :image.png?200 |" → DokuWiki image parser (without "[" and "|": the caption is separate content)
                $media = Media::parseMedia('{{' . rtrim(substr($match, 3), '|') . '}}');
                return [$state, $media];

            case DOKU_LEXER_UNMATCHED:
                $handler->addCall('cdata', [$match], $pos);
                return false;

            case DOKU_LEXER_EXIT:
                return [$state, null];
        }
        return false;
    }

    /** @inheritDoc */
    public function render($format, Doku_Renderer $renderer, $data)
    {
        if (!is_array($data)) return false;
        [$state, $media] = $data;

        if ($format === 'metadata') {
            /** @var Doku_Renderer_metadata $renderer */
            if ($state === DOKU_LEXER_ENTER) {
                // image in the page metadata ("References for" in the media manager), as in imagebox
                if (is_array($media) && $media['src'] !== '') {
                    $call = $media['type'] === 'externalmedia' ? 'externalmedia' : 'internalmedia';
                    $renderer->$call($media['src'], $media['title']);
                }
                // caption is not part of the page abstract (page description and OpenGraph of the semantic plugin), as in imagebox
                $this->stack[] = $renderer->capture;
                $renderer->capture = false;
            } elseif ($state === DOKU_LEXER_EXIT && $this->stack !== []) {
                $renderer->capture = array_pop($this->stack);
            }
            return true;
        }
        if ($format !== 'xhtml') return false;

        /** @var Doku_Renderer_xhtml $renderer */
        if ($state === DOKU_LEXER_ENTER) {
            // the HTML is created at the closing tag: the caption (rendered in between) is also the alt text
            $this->stack[] = [strlen($renderer->doc), $media];
        } elseif ($state === DOKU_LEXER_EXIT && $this->stack !== []) {
            [$start, $media] = array_pop($this->stack);
            $caption = trim(substr($renderer->doc, $start));
            $renderer->doc = substr($renderer->doc, 0, $start) . $this->figureHtml($renderer, $media, $caption);
        }
        return true;
    }

    /**
     * Missing image height from the proportions of the file (as in imagebox): the browser reserves the space before
     * the image loads, so the content below does not jump. An image without a size stays unchanged
     * (file URL without w and h, size from the file).
     *
     * @param array $media result of Media::parseMedia()
     */
    protected function withSize(array $media): array
    {
        global $ID;
        if (!$media['width'] === !$media['height']) return $media; // both dimensions given or none
        [$src] = sexplode('#', (string) $media['src'], 2);
        $id = (new MediaResolver($ID))->resolveId($src);
        if (!media_exists($id)) return $media;
        $size = @getimagesize(mediaFN($id));
        if (!$size || !$size[0] || !$size[1]) return $media;

        if (!$media['height']) {
            $media['height'] = (int) round($media['width'] * $size[1] / $size[0]);
        } else {
            $media['width'] = (int) round($media['height'] * $size[0] / $size[1]);
        }
        return $media;
    }

    /**
     * HTML of an image with a caption
     *
     * @param Doku_Renderer_xhtml $renderer
     * @param array $media result of Media::parseMedia()
     * @param string $caption caption HTML
     */
    protected function figureHtml(Doku_Renderer $renderer, array $media, string $caption): string
    {
        $alt = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($caption), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $call = $media['type'] === 'externalmedia' ? 'externalmedia' : 'internalmedia';
        if ($call === 'internalmedia') $media = $this->withSize($media);

        // no alignment on the image: the figure is aligned (the class mediaright etc. would float only the image)
        $html = $media['src'] === '' ? '' : (string) $renderer->$call(
            $media['src'],
            $alt !== '' ? $alt : null,
            null,
            $media['width'],
            $media['height'],
            $media['cache'],
            $media['linking'],
            true
        );
        $html = preg_replace('/<img\b([^>]*?)\sclass="([^"]*)"/', '<img$1 class="$2 figure-img wi-figure-img"', $html, 1);
        $srcset = $call === 'internalmedia' ? $this->srcset($media) : '';
        if ($srcset !== '') $html = preg_replace('/<img\b/', '<img srcset="' . hsc($srcset) . '"', $html, 1);
        // no tooltip with the caption: it is visible below the image and in the alt attribute
        $html = preg_replace('/(<img\b[^>]*?)\stitle="[^"]*"/', '$1', $html, 1);

        // zoom icon inside the image link
        if (str_starts_with($html, '<a ') && str_contains($html, '<img')) {
            $html = preg_replace('/<\/a>$/', '<span class="wi-figure-zoom" aria-hidden="true">'
                . '<i class="bi bi-arrows-angle-expand"></i></span></a>', $html, 1);
            $html = preg_replace('/^<a\b([^>]*?)\sclass="([^"]*)"/', '<a$1 class="$2 wi-figure-link"', $html, 1);
        }

        $classes = ['figure', 'wi-figure'];
        switch ($media['align']) {
            case 'right':
                $classes[] = 'wi-figure-end';
                break;
            case 'left':
                $classes[] = 'wi-figure-start';
                break;
            case 'center':
                $classes[] = 'wi-figure-center';
                break;
        }

        return '<figure class="' . implode(' ', $classes) . '">' . $html
            . ($caption !== '' ? '<figcaption class="figure-caption wi-figure-caption">' . $caption . '</figcaption>' : '')
            . '</figure>' . DOKU_LF;
    }

    /**
     * Image for high-density screens, as in gallery.php: srcset with a thumbnail of double size or, when the file is smaller,
     * with the file itself and its density (no enlarging, only with the same proportions, because a thumbnail with both
     * dimensions is cropped). Only raster images of the wiki displayed smaller than the file.
     *
     * @param array $media result of Media::parseMedia() with the size completed (withSize())
     * @return string srcset attribute value or ''
     */
    protected function srcset(array $media): string
    {
        global $ID;
        $w = (int) $media['width'];
        $h = (int) $media['height'];
        if (!$w || !$h) return '';
        [$src] = sexplode('#', (string) $media['src'], 2);
        $id = (new MediaResolver($ID))->resolveId($src);
        if (!preg_match('/\.(jpe?g|png|gif|webp)$/i', $id) || !media_exists($id)) return '';
        $size = @getimagesize(mediaFN($id));
        if (!$size || $size[0] <= $w || $size[1] <= $h) return '';

        $params = ($media['cache'] ?? 'cache') !== 'cache' ? ['cache' => $media['cache']] : [];
        if ($size[0] >= 2 * $w && $size[1] >= 2 * $h) {
            return ml($id, ['w' => 2 * $w, 'h' => 2 * $h] + $params, true, '&') . ' 2x';
        }
        if (abs($size[0] / $size[1] - $w / $h) > 0.01) return '';
        return ml($id, $params, true, '&') . ' ' . round($size[0] / $w, 2) . 'x';
    }
}
