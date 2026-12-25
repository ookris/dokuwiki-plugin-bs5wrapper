<?php

namespace dokuwiki\plugin\bs5wrapper;

use Doku_Renderer;
use dokuwiki\Extension\SyntaxPlugin;
use dokuwiki\Parsing\Handler;

/**
 * Bootstrap 5 Wrapper: common part of the components
 *
 * Every component is a pair of tags <tag attributes>…</tag>. The base class:
 * - connects the patterns with the DokuWiki parser (wiki headings inside block components, as in bootswrapper),
 * - reads the attributes and checks them against the allowed values (with a message in the preview),
 * - provides functions that build escaped HTML.
 *
 * Unlike in bootswrapper, attribute values never reach the HTML without hsc(), classes and icons pass a character
 * filter, and the state between the opening and closing tag is kept on a stack, so nested tags of the same kind work.
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */
abstract class SyntaxBase extends SyntaxPlugin
{
    /** @var string DokuWiki paragraph mode: normal (inline), block or stack */
    protected $pType = 'normal';

    /** @var string opening pattern (with a lookahead to the closing tag, as in bootswrapper) */
    protected $patternStart = '';

    /** @var string closing pattern */
    protected $patternEnd = '';

    /** @var bool the tag accepts attributes (<grid> and <row> have a fixed pattern without attributes) */
    protected $acceptsAttributes = true;

    /** @var bool wiki headings (== … ==) inside the component */
    protected $allowHeaders = false;

    /**
     * Component attributes: name => [type, values, default]
     * type: string (any text), enum (one of values), boolean, integer (one of values)
     *
     * @var array<string, array>
     */
    protected $tagAttributes = [];

    /**
     * Common attributes. bootswrapper also had style and title; style is omitted (arbitrary CSS in the content),
     * title is an attribute of the components that use it (panel, callout, tooltip).
     */
    protected const CORE_ATTRIBUTES = [
        'id'    => ['type' => 'string'],
        'class' => ['type' => 'string'],
        'lang'  => ['type' => 'string'],
        'dir'   => ['type' => 'enum', 'values' => ['ltr', 'rtl']],
    ];

    /** @var array stack with the state of open tags of this component (data from the opening tag needed at the closing one) */
    protected $stack = [];

    /**
     * Context stack shared by all components: accordion and panel push their kind here,
     * so that a panel knows that it is directly inside <accordion>
     *
     * @var array<int, array>
     */
    protected static $context = [];

    /** @inheritDoc */
    public function getType()
    {
        return 'formatting';
    }

    /** @inheritDoc */
    public function getAllowedTypes()
    {
        return ['container', 'formatting', 'substition', 'protected', 'disabled', 'paragraphs'];
    }

    /** @inheritDoc */
    public function getPType()
    {
        return $this->pType;
    }

    /** @inheritDoc */
    public function getSort()
    {
        return 195;
    }

    /**
     * Description of the component for the "Insert element" dialog of the editor toolbar (action.php)
     *
     * @return array{attributes: array<string, array>, block: bool}
     *         own attributes of the component plus id and class (none when the tag accepts no attributes);
     *         block: the tag goes on separate lines
     */
    public function getToolbarInfo(): array
    {
        $core = array_intersect_key(self::CORE_ATTRIBUTES, ['id' => 1, 'class' => 1]);
        return [
            'attributes' => $this->acceptsAttributes ? array_merge($this->tagAttributes, $core) : [],
            'block'      => $this->pType !== 'normal',
        ];
    }

    /**
     * Parser mode name, e.g. plugin_bs5wrapper_panel
     */
    protected function modeName(): string
    {
        return 'plugin_' . $this->getPluginName() . '_' . $this->getPluginComponent();
    }

    /** @inheritDoc */
    public function connectTo($mode)
    {
        $this->Lexer->addEntryPattern($this->patternStart, $mode, $this->modeName());
    }

    /** @inheritDoc */
    public function postConnect()
    {
        $this->Lexer->addExitPattern($this->patternEnd, $this->modeName());
        if ($this->allowHeaders) {
            $this->Lexer->addPattern('[ \t]*={2,}[^\n]+={2,}[ \t]*(?=\n)', $this->modeName());
        }
    }

    /** @inheritDoc */
    public function handle($match, $state, $pos, Handler $handler)
    {
        switch ($state) {
            case DOKU_LEXER_ENTER:
                [$tag, $attributes] = $this->parseTag($match);
                $isBlock = ($tag !== '' && $tag === strtoupper($tag) && $tag !== strtolower($tag));
                return [$state, $match, $pos, $this->checkAttributes($attributes), $isBlock];

            case DOKU_LEXER_MATCHED:
                // wiki heading inside the component (as in bootswrapper: without opening a section)
                $title = trim($match);
                $level = max(1, 7 - strspn($title, '='));
                $handler->addCall('header', [trim(trim($title, '=')), $level, $pos], $pos);
                return false;

            case DOKU_LEXER_UNMATCHED:
                $handler->addCall('cdata', [$match], $pos);
                return false;

            case DOKU_LEXER_EXIT:
                return [$state, $match, $pos];
        }
        return false;
    }

    /** @inheritDoc */
    public function render($format, Doku_Renderer $renderer, $data)
    {
        if (!is_array($data) || $data === []) return false;
        if ($format === 'metadata') {
            if ($data[0] === DOKU_LEXER_ENTER) self::recordIcons($renderer, $data[3] ?? []);
            return true;
        }
        if ($format !== 'xhtml') return false;

        /** @var \Doku_Renderer_xhtml $renderer */
        $state = $data[0];
        if ($state === DOKU_LEXER_ENTER) {
            $this->renderEnter($renderer, $this->withDefaults($data[3] ?? []), (bool) ($data[4] ?? false), (int) $data[2]);
        } elseif ($state === DOKU_LEXER_EXIT) {
            $this->renderExit($renderer, (int) $data[2], (string) $data[1]);
        }
        return true;
    }

    /**
     * Bootstrap Icons from the tag attributes (icon, class) in the page metadata: plugin_bs5wrapper icons, a list of names
     * without "bi-". The bootstrap5 template loads the full icon set only on pages with an icon outside its subset
     * (Template::iconStylesheet()). This is current metadata (meta), so a removed icon disappears from the list
     * when the metadata is rendered again.
     *
     * @param \Doku_Renderer_metadata $renderer
     * @param array<string, mixed> $attr
     */
    protected static function recordIcons(Doku_Renderer $renderer, array $attr): void
    {
        foreach ($attr as $value) {
            if (!is_string($value) || !preg_match_all('/(?<![\w-])bi-([a-z0-9]+(?:-[a-z0-9]+)*)/', $value, $m)) continue;
            $icons = $renderer->meta['plugin_bs5wrapper']['icons'] ?? [];
            $renderer->meta['plugin_bs5wrapper']['icons'] = array_values(array_unique([...$icons, ...$m[1]]));
        }
    }

    /**
     * HTML of the opening tag
     *
     * @param \Doku_Renderer_xhtml $renderer
     * @param array $attr checked attributes (with default values)
     * @param bool $isBlock tag name in upper case (e.g. <LABEL>)
     * @param int $pos position of the tag in the page text
     */
    abstract protected function renderEnter(Doku_Renderer $renderer, array $attr, bool $isBlock, int $pos): void;

    /**
     * HTML of the closing tag
     *
     * @param \Doku_Renderer_xhtml $renderer
     * @param int $pos position of the closing tag in the page text
     * @param string $match closing tag
     */
    abstract protected function renderExit(Doku_Renderer $renderer, int $pos, string $match): void;

    // ------------------------------------------------------------------
    // Attributes

    /**
     * Tag name and attributes from the opening text, e.g. <panel type="info" title="A &amp; B">
     *
     * Attributes in double or single quotes; HTML entities are decoded as in XML, a bare & is accepted.
     *
     * @return array{0: string, 1: array<string, string>}
     */
    protected function parseTag(string $match): array
    {
        $tag = preg_match('/^<\s*([A-Za-z][\w-]*)/', $match, $m) ? $m[1] : '';
        $attributes = [];
        $inner = substr($match, strlen($m[0] ?? '<'));
        if (preg_match_all('/([A-Za-z][\w-]*)\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/', $inner, $all, PREG_SET_ORDER)) {
            foreach ($all as $a) {
                $value = ($a[3] ?? '') !== '' ? $a[3] : $a[2];
                $attributes[strtolower($a[1])] = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
        }
        return [$tag, $attributes];
    }

    /**
     * Attribute values checked against the allowed ones: an unknown attribute is skipped, a wrong value becomes the default.
     * Both cases show a message in the page preview (do=preview), as in bootswrapper.
     *
     * @param array<string, string> $attributes
     * @return array<string, mixed> all attributes of the component: value from the tag or the default (null = none)
     */
    protected function checkAttributes(array $attributes): array
    {
        $definitions = array_merge(self::CORE_ATTRIBUTES, $this->tagAttributes);
        $result = [];
        foreach ($definitions as $name => $def) {
            $result[$name] = $def['default'] ?? null;
        }

        foreach ($attributes as $name => $value) {
            if (!isset($definitions[$name])) {
                $this->previewMsg(sprintf('Unknown attribute <code>%s</code>', hsc($name)), -1);
                continue;
            }
            $def = $definitions[$name];
            $value = trim($value);
            if ($value === '') continue;

            switch ($def['type']) {
                case 'boolean':
                    $lower = strtolower($value);
                    if (in_array($lower, ['true', '1'], true)) {
                        $result[$name] = true;
                        continue 2;
                    }
                    if (in_array($lower, ['false', '0'], true)) {
                        $result[$name] = false;
                        continue 2;
                    }
                    break;
                case 'enum':
                case 'integer':
                    if (in_array($value, array_map('strval', $def['values']), true)) {
                        $result[$name] = $def['type'] === 'integer' ? (int) $value : $value;
                        continue 2;
                    }
                    break;
                default:
                    $result[$name] = $value;
                    continue 2;
            }

            $this->previewMsg(sprintf(
                'Invalid value (<code>%s</code>) for <code>%s</code> attribute. It will apply the default value <code>%s</code>',
                hsc($value),
                hsc($name),
                hsc(var_export($def['default'] ?? null, true))
            ), 2);
        }
        return $result;
    }

    /**
     * Missing attributes with their default values
     *
     * Cached page instructions (data/cache/*.i) depend only on the page text, the parser and the configuration, not on the
     * plugin files. After an update that adds an attribute, old instructions lack its key, and the page is rendered from
     * them until the cache is cleared.
     *
     * @param array<string, mixed> $attr
     * @return array<string, mixed>
     */
    protected function withDefaults(array $attr): array
    {
        foreach (array_merge(self::CORE_ATTRIBUTES, $this->tagAttributes) as $name => $def) {
            if (!array_key_exists($name, $attr)) $attr[$name] = $def['default'] ?? null;
        }
        return $attr;
    }

    /**
     * Message shown only in the page preview
     */
    protected function previewMsg(string $html, int $level): void
    {
        global $ACT;
        if ($ACT !== 'preview') return;
        msg('<strong>Bootstrap 5 Wrapper – ' . hsc($this->getPluginComponent()) . '</strong>: ' . $html, $level);
    }

    // ------------------------------------------------------------------
    // HTML

    /**
     * Escaped HTML attributes. null, false or '' skips the attribute, true outputs the bare attribute,
     * an array is a list of classes (empty items are skipped).
     *
     * @param array<string, mixed> $attributes
     */
    protected function htmlAttributes(array $attributes): string
    {
        $html = '';
        foreach ($attributes as $name => $value) {
            if (is_array($value)) $value = implode(' ', array_unique(array_filter($value, 'strlen')));
            if ($value === null || $value === false || $value === '') continue;
            $html .= ($value === true) ? ' ' . $name : ' ' . $name . '="' . hsc((string) $value) . '"';
        }
        return $html;
    }

    /**
     * Common attributes (id, class, lang, dir) of the tag as HTML attributes; $classes come first
     *
     * @param array<string, mixed> $attr
     * @param string[] $classes
     * @return array<string, mixed>
     */
    protected function coreAttributes(array $attr, array $classes): array
    {
        $id = $attr['id'] ?? null;
        // no ":" and ".": the ID is also used in CSS selectors (data-bs-target="#…" in the accordion)
        if ($id !== null && !preg_match('/^[A-Za-z][\w-]*$/', $id)) {
            $this->previewMsg(sprintf('Invalid value (<code>%s</code>) for <code>id</code> attribute', hsc($id)), 2);
            $id = null;
        }
        return [
            'id'    => $id,
            'class' => array_merge($classes, self::classTokens((string) ($attr['class'] ?? ''))),
            'lang'  => $attr['lang'] ?? null,
            'dir'   => $attr['dir'] ?? null,
        ];
    }

    /**
     * CSS classes from text: only letters, digits, - and _ (e.g. "bi bi-house")
     *
     * @return string[]
     */
    protected static function classTokens(string $value): array
    {
        return array_values(array_filter(
            preg_split('/\s+/', trim($value)) ?: [],
            static fn($token) => $token !== '' && preg_match('/^[A-Za-z0-9_-]+$/', $token)
        ));
    }

    /**
     * Icon from Bootstrap Icons classes (icon attribute, e.g. "bi bi-house"), decorative for screen readers
     *
     * @param string[] $extraClasses
     */
    protected static function iconHtml(?string $classes, array $extraClasses = []): string
    {
        $tokens = self::classTokens((string) $classes);
        if ($tokens === []) return '';
        return '<i class="' . hsc(implode(' ', array_merge($extraClasses, $tokens))) . '" aria-hidden="true"></i>';
    }

    /**
     * Adds classes to the first tag (e.g. <a …>) of an HTML fragment
     *
     * @param string[] $classes
     * @param string[] $remove classes to remove
     */
    protected static function addClassToTag(string $tag, array $classes, array $remove = []): string
    {
        $add = implode(' ', $classes);
        if (preg_match('/\sclass="([^"]*)"/', $tag, $m)) {
            $existing = array_diff(preg_split('/\s+/', trim($m[1])) ?: [], $remove, $classes);
            $value = trim($add . ' ' . implode(' ', $existing));
            return str_replace($m[0], ' class="' . $value . '"', $tag);
        }
        return preg_replace('/^<(\w+)/', '<$1 class="' . $add . '"', $tag, 1);
    }

    /**
     * ID that does not depend on the rendering order: page + position of the tag in the text.
     * The sidebar and the page content are separate documents in the cache, so a counter in memory
     * would give both the same IDs.
     */
    protected static function stableId(string $prefix, int $pos): string
    {
        global $ID;
        return $prefix . substr(md5((string) $ID . ':' . $pos), 0, 8);
    }
}
