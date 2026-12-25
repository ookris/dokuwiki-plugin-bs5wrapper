<?php

use dokuwiki\Extension\SyntaxPlugin;
use dokuwiki\File\MediaResolver;
use dokuwiki\Parsing\Handler;
use dokuwiki\Utf8\PhpString;

/**
 * Bootstrap 5 Wrapper: gallery {{gallery>namespace?options}} (syntax of the gallery plugin)
 *
 * Supported options (as in gallery, separated with &, ? or a comma):
 * - thumbnail size WxH (default 150x150), preview size WXH (capital X, default 1600X1200),
 * - file name pattern with * (e.g. summer_*), N: number of columns, =N: at most N images, +N: skip the first N,
 * - lightbox / nolightbox (default lightbox), crop / nocrop (default crop: thumbnails are cropped to the size),
 * - showtitle, showname, direct (link to the file instead of the details page), recursive, reverse,
 * - titlesort, datesort, modsort; left, right, center, full (or a space before / after the name as in gallery).
 * Skipped with a message in the preview: random, ~N (gallery pages), RSS feeds (http URL).
 * Cache: a page with a gallery depends on the modification time of the namespace folder (and subfolders with recursive),
 * so a new or removed image shows up at once (action.php, PARSER_CACHE_USE; list of galleries in the page metadata:
 * plugin_bs5wrapper gallery). nocache: page with the gallery without the cache, as in gallery.
 *
 * HTML: div.wi-gallery (CSS grid, size in the --wi-gallery-* variables) > figure.wi-gallery-item
 * > a.wi-gallery-link > img + figcaption. Preview: Bootstrap 5 modal (script.js).
 * Without JS a thumbnail opens the image details page.
 *
 * gallery and this component have the same pattern: never enable both.
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    WinISO.pl
 */
class syntax_plugin_bs5wrapper_gallery extends SyntaxPlugin
{
    /** Image extensions (as in gallery) */
    protected const IMG_REGEX = '/\.(jpe?g|gif|png|svg|webp)$/i';

    /** Default options */
    protected const DEFAULTS = [
        'thumbWidth'  => 150,
        'thumbHeight' => 150,
        'boxWidth'    => 1600,
        'boxHeight'   => 1200,
        'columns'     => 0,
        'filter'      => '',
        'lightbox'    => true,
        'crop'        => true,
        'showtitle'   => false,
        'showname'    => false,
        'direct'      => false,
        'recursive'   => false,
        'reverse'     => false,
        'sort'        => 'file',
        'limit'       => 0,
        'offset'      => 0,
        'align'       => 'full',
        'nocache'     => false,
        'unsupported' => [],
    ];

    /** @inheritDoc */
    public function getType()
    {
        return 'substition';
    }

    /** @inheritDoc */
    public function getPType()
    {
        return 'block';
    }

    /** @inheritDoc */
    public function getSort()
    {
        // like gallery: before the regular DokuWiki image (320)
        return 301;
    }

    /** @inheritDoc */
    public function connectTo($mode)
    {
        $this->Lexer->addSpecialPattern('\{\{gallery>[^}]*\}\}', $mode, 'plugin_bs5wrapper_gallery');
    }

    /** @inheritDoc */
    public function handle($match, $state, $pos, Handler $handler)
    {
        global $ID;
        $match = substr($match, 10, -2);

        $opts = self::DEFAULTS;
        // space before the name = right, after the name = left (as in gallery)
        $right = str_starts_with($match, ' ');
        $left = str_ends_with($match, ' ');
        if ($right && $left) {
            $opts['align'] = 'center';
        } elseif ($right) {
            $opts['align'] = 'right';
        } elseif ($left) {
            $opts['align'] = 'left';
        }

        [$src, $params] = sexplode('?', $match, 2, '');
        $src = trim($src);
        if (preg_match('/^https?:\/\//i', $src)) {
            $opts['unsupported'][] = 'RSS';
            $src = '';
        } else {
            $src = (new MediaResolver($ID))->resolveId($src);
        }

        $this->parseOptions((string) $params, $opts);
        return [$src, $opts, $pos];
    }

    /**
     * Options from the text after "?" (the same names as in gallery)
     *
     * @param array<string, mixed> $opts
     */
    protected function parseOptions(string $params, array &$opts): void
    {
        $sorts = ['titlesort' => 'title', 'datesort' => 'date', 'modsort' => 'mod'];
        $flags = ['lightbox', 'crop', 'showtitle', 'showname', 'direct', 'recursive', 'reverse'];

        foreach (preg_split('/[\s,&?]+/', $params, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $param) {
            if (isset($sorts[$param])) {
                $opts['sort'] = $sorts[$param];
            } elseif (in_array($param, ['left', 'right', 'center', 'full'], true)) {
                $opts['align'] = $param;
            } elseif (preg_match('/^=(\d+)$/', $param, $m)) {
                $opts['limit'] = (int) $m[1];
            } elseif (preg_match('/^\+(\d+)$/', $param, $m)) {
                $opts['offset'] = (int) $m[1];
            } elseif (preg_match('/^\d+$/', $param)) {
                $opts['columns'] = min(12, (int) $param);
            } elseif (preg_match('/^(\d+)([xX])(\d+)$/', $param, $m)) {
                $w = max(16, min(2000, (int) $m[1]));
                $h = max(16, min(2000, (int) $m[3]));
                if ($m[2] === 'X') {
                    [$opts['boxWidth'], $opts['boxHeight']] = [$w, $h];
                } else {
                    [$opts['thumbWidth'], $opts['thumbHeight']] = [$w, $h];
                }
            } elseif (str_contains($param, '*')) {
                $opts['filter'] = '/^' . str_replace('\\*', '.*?', preg_quote($param, '/')) . '$/';
            } elseif (in_array($param, ['cache', 'nocache'], true)) {
                $opts['nocache'] = $param === 'nocache';
            } else {
                $negated = str_starts_with($param, 'no') && in_array(substr($param, 2), $flags, true);
                $name = $negated ? substr($param, 2) : $param;
                if (in_array($name, $flags, true)) {
                    $opts[$name] = !$negated;
                } else {
                    $opts['unsupported'][] = $param;
                }
            }
        }
    }

    /** @inheritDoc */
    public function render($format, Doku_Renderer $renderer, $data)
    {
        if (!is_array($data) || count($data) < 3) return false;
        [$src, $opts, $pos] = $data;
        $opts += self::DEFAULTS; // cached instructions from before an update (e.g. without nocache)

        if ($format === 'metadata') {
            // gallery source for the cache dependency (action.php, handleParserCache)
            if ($src !== '') {
                $renderer->meta['plugin_bs5wrapper']['gallery'][] = ['src' => $src, 'recursive' => (bool) $opts['recursive']];
            }
            // images in the page metadata ("References for" in the media manager), as in gallery
            foreach ($this->images($src, $opts) as $image) {
                $renderer->internalmedia(':' . $image['id']); // ":" = absolute ID
            }
            return true;
        }
        if ($format !== 'xhtml') return false;

        if ($opts['nocache']) $renderer->info['cache'] = false;

        global $ACT;
        if ($opts['unsupported'] !== [] && $ACT === 'preview') {
            msg('<strong>Bootstrap 5 Wrapper – gallery</strong>: '
                . sprintf($this->getLang('gallery_unsupported'), '<code>' . hsc(implode(' ', $opts['unsupported'])) . '</code>'), 2);
        }

        $images = $this->images($src, $opts);
        if ($images === []) {
            $renderer->doc .= '<div class="wi-gallery-empty">' . hsc($this->getLang('gallery_empty')) . '</div>' . DOKU_LF;
            return true;
        }

        $style = '--wi-gallery-size:' . (int) $opts['thumbWidth'] . 'px';
        if ($opts['columns'] > 0) $style .= ';--wi-gallery-cols:' . (int) $opts['columns'];
        $classes = ['wi-gallery', 'wi-gallery-' . $opts['align']];
        if ($opts['columns'] > 0) $classes[] = 'wi-gallery-cols';

        global $ID;
        $html = '<div class="' . implode(' ', $classes) . '" style="' . $style . '"'
            . ($opts['lightbox'] ? ' data-wi-gallery="' . hsc('g' . substr(md5($ID . ':' . $pos), 0, 8)) . '"' : '')
            . '>' . DOKU_LF;
        foreach ($images as $image) {
            $html .= $this->imageHtml($image, $opts);
        }
        $renderer->doc .= $html . '</div>' . DOKU_LF;
        return true;
    }

    /**
     * Images of a namespace (or a single file) after filtering, sorting, offset and limit
     *
     * @param array<string, mixed> $opts
     * @return array<int, array{id: string, file: string, name: string, title: string, width: int, height: int, ctime: int, mtime: int}>
     */
    protected function images(string $src, array $opts): array
    {
        global $conf;
        if ($src === '') return [];

        $ids = [];
        if (media_exists($src) && !is_dir(mediaFN($src))) {
            if (preg_match(self::IMG_REGEX, $src) && auth_quickaclcheck(getNS($src) . ':*') >= AUTH_READ) $ids[] = $src;
        } else {
            $found = [];
            search($found, $conf['mediadir'], [$this, 'searchCallback'], [
                'depth'  => $opts['recursive'] ? 0 : 1,
                'filter' => $opts['filter'],
            ], utf8_encodeFN(str_replace(':', '/', $src)));
            $ids = $found;
        }

        $images = [];
        foreach ($ids as $id) {
            $file = mediaFN($id);
            if (!is_file($file)) continue;
            $meta = new JpegMeta($file);
            $name = PhpString::basename($file);
            $title = (string) $meta->getField('Simple.Title');
            if ($title === '' || $title === $name) {
                $title = PhpString::ucwords(str_replace('_', ' ', preg_replace(self::IMG_REGEX, '', $name)));
            }
            $images[] = [
                'id'     => $id,
                'file'   => $file,
                'name'   => $name,
                'title'  => $title,
                'width'  => (int) $meta->getField('File.Width'),
                'height' => (int) $meta->getField('File.Height'),
                'ctime'  => (int) $meta->getField('Date.EarliestTime'),
                'mtime'  => (int) filemtime($file),
            ];
        }

        $key = ['file' => 'name', 'title' => 'title', 'date' => 'ctime', 'mod' => 'mtime'][$opts['sort']] ?? 'name';
        usort($images, static fn($a, $b) => is_int($a[$key]) ? $a[$key] <=> $b[$key] : strnatcasecmp($a[$key], $b[$key]));
        if ($opts['reverse']) $images = array_reverse($images);

        return array_slice($images, $opts['offset'], $opts['limit'] > 0 ? $opts['limit'] : null);
    }

    /**
     * search() callback: images with read permission for the namespace that match the filter
     */
    public function searchCallback(&$data, $base, $file, $type, $lvl, $opts)
    {
        if ($type === 'd') {
            if (empty($opts['depth'])) return true;
            return substr_count($file, '/') < $opts['depth'];
        }
        $id = pathID($file, true);
        if ($id !== cleanID($id)) return false;
        if (auth_quickaclcheck(getNS($id) . ':*') < AUTH_READ) return false;
        if (!preg_match(self::IMG_REGEX, $file)) return false;
        if ($opts['filter'] && !preg_match($opts['filter'], noNS($id))) return false;
        $data[] = $id;
        return false;
    }

    /**
     * HTML of a single thumbnail
     *
     * @param array<string, mixed> $image
     * @param array<string, mixed> $opts
     */
    protected function imageHtml(array $image, array $opts): string
    {
        global $ID;
        [$w, $h] = $this->thumbSize($image, $opts, 1);
        [$w2, $h2] = $this->thumbSize($image, $opts, 2);

        $detail = ml($image['id'], ['id' => $ID], $opts['direct'], '&');
        $img = [
            'src'     => ml($image['id'], ['w' => $w, 'h' => $h], true, '&'),
            'width'   => $w,
            'height'  => $h,
            'alt'     => $image['title'],
            'loading' => 'lazy',
            'class'   => 'wi-gallery-img',
        ];
        if ($w2 > $w) $img['srcset'] = ml($image['id'], ['w' => $w2, 'h' => $h2], true, '&') . ' 2x';

        $link = ['href' => $detail, 'class' => 'wi-gallery-link media'];
        if ($opts['lightbox']) {
            $link['data-wi-src'] = $this->boxUrl($image, $opts);
            $link['data-wi-caption'] = $image['title'];
        }

        $html = '<figure class="wi-gallery-item"><a ' . buildAttributes($link) . '><img ' . buildAttributes($img) . ' /></a>';
        if ($opts['showtitle'] || $opts['showname']) {
            $html .= '<figcaption class="wi-gallery-caption">';
            if ($opts['showtitle']) $html .= '<a href="' . hsc($detail) . '" class="wi-gallery-title">' . hsc($image['title']) . '</a>';
            if ($opts['showname']) $html .= '<a href="' . hsc($detail) . '" class="wi-gallery-name">' . hsc($image['name']) . '</a>';
            $html .= '</figcaption>';
        }
        return $html . '</figure>' . DOKU_LF;
    }

    /**
     * Thumbnail size (as in gallery): small images are not enlarged, cropped or fitted
     *
     * @param array<string, mixed> $image
     * @param array<string, mixed> $opts
     * @return int[]
     */
    protected function thumbSize(array $image, array $opts, int $scale): array
    {
        $tw = $opts['thumbWidth'] * $scale;
        $th = $opts['thumbHeight'] * $scale;
        if (!$image['width'] || !$image['height']) return [$tw, $th];
        if ($image['width'] < $tw && $image['height'] < $th) return [$image['width'], $image['height']];
        if ($opts['crop']) return [$tw, $th];
        return self::fit($image['width'], $image['height'], $tw, $th);
    }

    /**
     * URL of the image in the preview: reduced to the preview size, never enlarged
     *
     * @param array<string, mixed> $image
     * @param array<string, mixed> $opts
     */
    protected function boxUrl(array $image, array $opts): string
    {
        if (!$image['width'] || !$image['height']) return ml($image['id'], '', true, '&');
        [$w, $h] = self::fit($image['width'], $image['height'], $opts['boxWidth'], $opts['boxHeight']);
        if ($w >= $image['width'] || $h >= $image['height']) return ml($image['id'], '', true, '&');
        return ml($image['id'], ['w' => $w, 'h' => $h], true, '&');
    }

    /**
     * Dimensions fitted into a rectangle, keeping the proportions
     *
     * @return int[]
     */
    protected static function fit(int $w, int $h, int $boxW, int $boxH): array
    {
        $scale = min($boxW / $w, $boxH / $h);
        return [max(1, (int) round($w * $scale)), max(1, (int) round($h * $scale))];
    }
}
