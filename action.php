<?php

/**
 * Bootstrap 5 Wrapper: section editing of panels and the editor toolbar button
 *
 * - A panel (<panel>) marks its own editable section in the HTML (startSectionEdit with the target
 *   plugin_bs5wrapper_panel and the panel title as the name: button tooltip and edit summary, as with headings).
 *   This class makes the editor treat such a section like a regular wiki section.
 * - The "Insert element" button on the editor toolbar opens a dialog with a form for the component attributes (script.js).
 *   It is a <dialog> on the edit page; the description of the components (attributes, values, strings)
 *   is part of the button definition (TOOLBAR_DEFINE).
 *
 * @license   GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author    Giuseppe Di Terlizzi <giuseppe.diterlizzi@gmail.com> (bootswrapper, (C) 2015-2020)
 * @author    WinISO.pl (rewritten for Bootstrap 5, 2026)
 */

use dokuwiki\Extension\ActionPlugin;
use dokuwiki\Extension\Event;
use dokuwiki\Extension\EventHandler;
use dokuwiki\plugin\bs5wrapper\SyntaxBase;

class action_plugin_bs5wrapper extends ActionPlugin
{
    /** Section edit targets set by the plugin */
    private const SECTION_TARGETS = ['plugin_bs5wrapper_panel'];

    /**
     * Components in the "Insert element" dialog, in the order of the list:
     * key => [component: file in syntax/, tag: tag in the content, hide: attribute values left out of the form,
     * required: required attributes]. Strings: lang/xx/lang.php, keys tb_<key>, tb_<key>_desc, tb_<key>_sample.
     */
    private const TOOLBAR_COMPONENTS = [
        'panel'     => ['component' => 'panel', 'tag' => 'panel'],
        'callout'   => ['component' => 'callout', 'tag' => 'callout'],
        'alert'     => ['component' => 'alert', 'tag' => 'alert'],
        'label'     => ['component' => 'label', 'tag' => 'label'],
        'button'    => ['component' => 'button', 'tag' => 'button', 'hide' => ['size' => ['xs']]],
        'text'      => ['component' => 'text', 'tag' => 'text'],
        'textblock' => ['component' => 'textblock', 'tag' => 'TEXT'],
        'copy'      => ['component' => 'copy', 'tag' => 'copy'],
        'copyblock' => ['component' => 'copyblock', 'tag' => 'COPY'],
        'tooltip'   => ['component' => 'tooltip', 'tag' => 'tooltip', 'required' => ['title']],
        'grid'      => ['component' => 'grid', 'tag' => 'grid'],
        'col'       => ['component' => 'column', 'tag' => 'col'],
        'nav'       => ['component' => 'nav', 'tag' => 'nav'],
        'accordion' => ['component' => 'accordion', 'tag' => 'accordion'],
        'tabs'      => ['component' => 'tabs', 'tag' => 'tabs'],
        'tab'       => ['component' => 'tab', 'tag' => 'tab'],
        'steps'     => ['component' => 'steps', 'tag' => 'steps'],
    ];

    /** Suggestions for the "Icon" field (common Bootstrap Icons) */
    private const TOOLBAR_ICONS = [
        'bi bi-info-circle', 'bi bi-exclamation-triangle', 'bi bi-check-circle', 'bi bi-x-circle',
        'bi bi-question-circle', 'bi bi-lightbulb', 'bi bi-house', 'bi bi-hdd', 'bi bi-disc', 'bi bi-download',
        'bi bi-windows', 'bi bi-gear', 'bi bi-wrench', 'bi bi-list-task', 'bi bi-inbox', 'bi bi-mortarboard',
        'bi bi-link-45deg', 'bi bi-star',
    ];

    /** @inheritDoc */
    public function register(EventHandler $controller)
    {
        $controller->register_hook('EDIT_FORM_ADDTEXTAREA', 'BEFORE', $this, 'handleEditForm');
        $controller->register_hook('TOOLBAR_DEFINE', 'AFTER', $this, 'handleToolbar');
        $controller->register_hook('JS_CACHE_USE', 'BEFORE', $this, 'handleJsCache');
        $controller->register_hook('PARSER_CACHE_USE', 'BEFORE', $this, 'handleParserCache');
    }

    /**
     * A page with a {{gallery>…}} depends on the folders of its namespace: adding or removing a file changes the folder time,
     * so the HTML of the page is created again. Replacing a file under the same name does not change the HTML (thumbnails
     * have their own cache in lib/exe/fetch.php). List of galleries: page metadata from syntax/gallery.php.
     */
    public function handleParserCache(Event $event)
    {
        /** @var \dokuwiki\Cache\CacheParser $cache */
        $cache = $event->data;
        if ($cache->mode !== 'xhtml' || empty($cache->page)) return;
        $galleries = p_get_metadata($cache->page, 'plugin_bs5wrapper gallery', METADATA_DONT_RENDER);
        if (!is_array($galleries)) return;

        global $conf;
        $root = rtrim((string) $conf['mediadir'], '/');
        foreach ($galleries as $gallery) {
            $path = mediaFN((string) ($gallery['src'] ?? ''));
            if (is_file($path)) {
                $cache->depends['files'][] = $path;
                continue;
            }
            // the folder does not exist yet: creating it changes the time of its parent folder
            while (!is_dir($path) && strlen($path) > strlen($root)) $path = dirname($path);
            $cache->depends['files'][] = $path;
            if (empty($gallery['recursive']) || !is_dir($path)) continue;
            $dirs = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
                RecursiveIteratorIterator::SELF_FIRST
            );
            foreach ($dirs as $dir) {
                if ($dir->isDir()) $cache->depends['files'][] = $dir->getPathname();
            }
        }
    }

    /**
     * Editor: a panel section is a regular section text field
     */
    public function handleEditForm(Event $event)
    {
        if (!in_array($event->data['target'], self::SECTION_TARGETS, true)) return;
        $event->data['target'] = 'section';
    }

    /**
     * "Insert element" button on the editor toolbar (type bs5wrapper: function addBtnActionBs5wrapper in script.js)
     */
    public function handleToolbar(Event $event)
    {
        $components = $this->toolbarComponents();
        if ($components === []) return;

        $event->data[] = [
            'type'       => 'bs5wrapper',
            'title'      => $this->getLang('tb_toolbar'),
            'icon'       => '../../plugins/bs5wrapper/images/toolbar.svg',
            'block'      => true,
            'components' => $components,
            'icons'      => self::TOOLBAR_ICONS,
            'lang'       => $this->toolbarStrings(),
        ];
    }

    /**
     * js.php caches the toolbar definition and checks only the script and configuration files. The description of the
     * components comes from syntax/*.php and lang/, so a change there has to refresh the scripts too.
     */
    public function handleJsCache(Event $event)
    {
        $files = array_merge(
            glob(__DIR__ . '/syntax/*.php') ?: [],
            glob(__DIR__ . '/lang/*/lang.php') ?: [],
            [__FILE__, __DIR__ . '/SyntaxBase.php']
        );
        $depends = &$event->data->depends;
        $depends['files'] = array_merge($depends['files'] ?? [], $files);
    }

    /**
     * Components of the dialog with attributes read from the syntax classes (single source: $tagAttributes)
     *
     * @return array<int, array>
     */
    protected function toolbarComponents(): array
    {
        $result = [];
        foreach (self::TOOLBAR_COMPONENTS as $key => $cfg) {
            $syntax = plugin_load('syntax', 'bs5wrapper_' . $cfg['component']);
            if (!$syntax instanceof SyntaxBase) continue;
            $info = $syntax->getToolbarInfo();

            $attributes = [];
            foreach ($info['attributes'] as $name => $def) {
                $values = array_map('strval', $def['values'] ?? []);
                if (isset($cfg['hide'][$name])) {
                    $values = array_values(array_diff($values, $cfg['hide'][$name]));
                }
                $default = $def['default'] ?? null;
                $attributes[] = [
                    'name'     => $name,
                    'type'     => $def['type'],
                    'values'   => $values,
                    'default'  => is_bool($default) ? $default : ($default === null ? '' : (string) $default),
                    'label'    => $this->langFirst(["tb_attr_{$key}_{$name}", "tb_attr_{$name}"], $name),
                    'hint'     => $this->langFirst(["tb_hint_{$key}_{$name}", "tb_hint_{$name}"], ''),
                    'required' => in_array($name, $cfg['required'] ?? [], true),
                    'advanced' => in_array($name, ['id', 'class'], true),
                ];
            }

            $result[] = [
                'key'        => $key,
                'tag'        => $cfg['tag'],
                'block'      => $info['block'],
                'label'      => $this->langFirst(["tb_{$key}"], $cfg['tag']),
                'desc'       => $this->getLang("tb_{$key}_desc"),
                'sample'     => $this->getLang("tb_{$key}_sample"),
                'attributes' => $attributes,
            ];
        }
        return $result;
    }

    /**
     * Interface strings of the dialog
     *
     * @return array<string, mixed>
     */
    protected function toolbarStrings(): array
    {
        $keys = [
            'tb_title', 'tb_components', 'tb_content', 'tb_content_hint', 'tb_more', 'tb_preview', 'tb_insert',
            'tb_reset', 'tb_cancel', 'close', 'tb_default', 'tb_none', 'tb_required',
        ];
        $strings = [];
        foreach ($keys as $key) $strings[$key] = $this->getLang($key);
        $values = $this->getLang('tb_values');
        $strings['values'] = is_array($values) ? $values : [];
        return $strings;
    }

    /**
     * First non-empty string from a list of keys
     */
    protected function langFirst(array $keys, string $fallback): string
    {
        foreach ($keys as $key) {
            $text = $this->getLang($key);
            if (is_string($text) && $text !== '') return $text;
        }
        return $fallback;
    }
}
