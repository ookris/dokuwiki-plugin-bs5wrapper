<?php

/**
 * Tests of the bs5wrapper plugin
 *
 * They need the DokuWiki test environment (_test/ folder from the DokuWiki repository, PHPUnit), e.g.:
 *   git clone --depth 1 --branch release-2026-07-14d https://github.com/dokuwiki/dokuwiki.git dw-test
 *   cd dw-test/_test && composer install
 *   ln -s <path>/bs5wrapper ../lib/plugins/bs5wrapper
 *   ./vendor/bin/phpunit --group plugin_bs5wrapper
 * The images used in the tests (wiki:dokuwiki-128.png, wiki:test.svg) are part of the DokuWiki test data.
 *
 * @group plugin_bs5wrapper
 * @group plugins
 */
class general_plugin_bs5wrapper_test extends DokuWikiTest
{
    protected $pluginsEnabled = ['bs5wrapper'];

    /**
     * plugin.info.txt has the correct format and the base of this plugin
     */
    public function test_plugininfo()
    {
        $file = __DIR__ . '/../plugin.info.txt';
        $this->assertFileExists($file);

        $info = confToHash($file);

        foreach (['base', 'author', 'email', 'date', 'name', 'desc', 'url'] as $key) {
            $this->assertArrayHasKey($key, $info);
        }

        $this->assertEquals('bs5wrapper', $info['base']);
        $this->assertMatchesRegularExpression('/^https?:\/\//', $info['url']);
        $this->assertTrue(class_exists(\dokuwiki\MailUtils::class)
            ? \dokuwiki\MailUtils::isValid($info['email']) : mail_isvalid($info['email']));
        $this->assertMatchesRegularExpression('/^\d\d\d\d-\d\d-\d\d$/', $info['date']);
        $this->assertTrue(false !== strtotime($info['date']));
    }

    /**
     * The release must not contain a manager.dat file
     */
    public function test_no_manager_dat()
    {
        $this->assertFileDoesNotExist(__DIR__ . '/../manager.dat');
    }

    /**
     * Wiki text, HTML fragments that must be present and fragments that must not
     *
     * @return array<string, array{0: string, 1: string[], 2?: string[]}>
     */
    public static function provideSyntax(): array
    {
        return [
            'panel' => [
                '<panel type="info" title="Tytuł" icon="bi bi-house" footer="Stopka">treść</panel>',
                ['<div class="card wi-card wi-card-info sectionedit', '<div class="card-header"><h4 class="card-title">'
                    . '<i class="bi bi-house" aria-hidden="true"></i> Tytuł</h4></div>', '<div class="card-body">',
                    '<div class="card-footer">Stopka</div>'],
                ['panel-heading', 'panel-info'],
            ],
            'panel: zły typ' => [
                '<panel type="xxx">treść</panel>',
                ['wi-card-default'],
            ],
            'accordion' => [
                "<accordion>\n<panel title=\"A\">a</panel>\n<panel title=\"B\">b</panel>\n</accordion>",
                ['class="accordion wi-accordion"', 'class="accordion-item wi-accordion-item',
                    '<button class="accordion-button" type="button" data-bs-toggle="collapse"',
                    'aria-expanded="true"', 'class="accordion-button collapsed"', 'aria-expanded="false"',
                    'class="accordion-collapse collapse show"', 'data-bs-parent="#wi-acc-'],
                ['card-header', 'panel-group'],
            ],
            'accordion collapsed' => [
                "<accordion collapsed=\"true\">\n<panel title=\"A\">a</panel>\n</accordion>",
                ['class="accordion-button collapsed"'],
                ['collapse show'],
            ],
            'callout icon="true"' => [
                '<callout type="tip" icon="true" title="Porada">tekst</callout>',
                ['<div class="wi-callout wi-callout-warning"><i class="wi-callout-icon bi bi-lightbulb" aria-hidden="true">'
                    . '</i><div class="wi-callout-body"><h4 class="wi-callout-title">Porada</h4>', '<p>'],
                ['fa fa-', 'col-xs-'],
            ],
            'alert dismiss' => [
                '<alert type="danger" dismiss="true">tekst</alert>',
                ['class="alert alert-danger wi-alert alert-dismissible fade show"',
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="'],
                ['data-dismiss', 'role="alert"'],
            ],
            'label' => [
                '<label type="success">Tak</label>',
                ['<span class="badge wi-pill wi-pill-success">Tak</span>'],
                ['<i class=""></i>'],
            ],
            'text' => [
                '<text type="warning">a</text> <text type="muted" size="small">b</text>',
                ['<span class="wi-text text-warning-emphasis">a</span>', '<span class="wi-text text-body-secondary small">b</span>'],
            ],
            'TEXT jako blok' => [
                'przed <TEXT align="center">środek</TEXT> po',
                ['</p>' . "\n" . '<div class="wi-text text-center">środek</div>'],
                ['<p>' . "\n" . '<div'],
            ],
            'button' => [
                '<button type="default" size="xs">[[start|Start]]</button>',
                ['class="btn btn-outline-secondary wi-btn btn-sm wikilink'],
                ['data-btn-'],
            ],
            'grid i col' => [
                "<grid>\n<col xs=\"12\" md=\"6\">a</col>\n</grid>",
                ['<div class="row wi-grid"><div class="wi-col col-12 col-md-6">a</div></div>'],
                ['col-xs-'],
            ],
            'nav' => [
                "<nav type=\"pills\" stacked=\"true\">\n  * [[start|Start]]\n</nav>",
                ['<ul class="nav nav-pills flex-column">', '<li class="level1 nav-item">', 'class="nav-link wikilink'],
                ['data-nav-', '<div class="li">'],
            ],
            'tooltip' => [
                '<tooltip placement="auto" title="Opis **bez** parsera">x</tooltip>',
                ['<span class="wi-tooltip" data-bs-toggle="tooltip" data-bs-placement="auto" title="Opis **bez** parsera" tabindex="0">x</span>'],
                ['&lt;p&gt;', 'data-toggle'],
            ],
            // syntax compatible with imagebox, iframe and gallery; external image: test without files in data/media
            'obraz z podpisem' => [
                '[{{ https://example.com/a.png?100|Podpis **b** <x>}}]',
                ['<figure class="figure wi-figure wi-figure-end">', 'class="media figure-img wi-figure-img"',
                    'alt="Podpis b &lt;x&gt;"', 'width="100"',
                    '<figcaption class="figure-caption wi-figure-caption">Podpis <strong>b</strong> &lt;x&gt;</figcaption>'],
                ['thumb2', 'magnify', '<x>', 'title="Podpis'],
            ],
            'obraz z podpisem: nolink, na środku' => [
                '[{{ https://example.com/a.png?100&nolink |P}}]',
                ['<figure class="figure wi-figure wi-figure-center"><img ', '<figcaption'],
                ['<a ', 'wi-figure-zoom'],
            ],
            'ramka' => [
                '{{url>https://example.com/?a=1&b=2 100%,300px noborder|Tytuł}}',
                ['<iframe src="https://example.com/?a=1&amp;b=2" title="Tytuł" class="wi-iframe wi-iframe-noborder"'
                    . ' loading="lazy" style="width:100%;height:300px"></iframe>'],
                ['frameborder'],
            ],
            'ramka: proporcje' => [
                '{{url>//example.com/v 16x9 600px right|W}}',
                ['<span class="ratio ratio-16x9 wi-iframe-ratio wi-iframe-end" style="max-width:600px"><iframe'],
            ],
            'ramka: zły adres' => [
                '{{url>javascript:alert(1)|Zły}} {{url>data:text/html,x|D}}',
                ['<span class="wi-iframe-invalid">Zły</span>', '<span class="wi-iframe-invalid">D</span>'],
                ['<iframe', 'javascript:', 'data:'],
            ],
            'galeria: pusta przestrzeń' => [
                '{{gallery>:nie-ma-takiej-przestrzeni?200x200&lightbox}}',
                ['<div class="wi-gallery-empty">'],
                ['plugin-gallery'],
            ],
            'tooltip html="true"' => [
                '<tooltip title="**b**" html="true">x</tooltip>',
                ['data-bs-html="true" title="&lt;strong&gt;b&lt;/strong&gt;"'],
                ['title="&lt;p&gt;'],
            ],
            // components not present in bootswrapper
            'panel: poziom nagłówka' => [
                '<panel title="T" level="3">x</panel> <panel title="U" level="7">y</panel>',
                ['<h3 class="card-title">T</h3>', '<h4 class="card-title">U</h4>'],
            ],
            'accordion: poziom nagłówka' => [
                "<accordion>\n<panel title=\"A\" level=\"2\">a</panel>\n</accordion>",
                ['<h2 class="accordion-header'],
                ['<h4'],
            ],
            'copy' => [
                '**SHA1:** <copy> 89cd64e8 & <b> </copy>',
                ['<strong>SHA1:</strong> <span class="wi-copy"><span class="wi-copy-text">89cd64e8 &amp; &lt;b&gt;</span>'
                    . '<button type="button" class="wi-copy-btn" title="', '<i class="bi bi-clipboard" aria-hidden="true"></i>',
                    'data-wi-copied="'],
                ['<b>'],
            ],
            'COPY jako blok' => [
                "przed\n<COPY>\nGet-FileHash .\\a.iso\n  **dosłownie** //x// \\\\\n</COPY>\npo",
                ['</p>' . "\n" . '<div class="wi-copy wi-copy-block"><pre class="wi-copy-text">Get-FileHash .\\a.iso' . "\n"
                    . '  **dosłownie** //x// \\\\</pre>'],
                ['<strong>', '<em>', '<br'],
            ],
            'zakładki' => [
                "<tabs id=\"t\">\n<tab title=\"A\" icon=\"bi bi-windows\">a</tab>\n<tab title=\"B &amp; C\">\n== Nagłówek ==\nb\n</tab>\n</tabs>",
                ['<div id="t" class="wi-tabs"><ul class="nav nav-tabs wi-tabs-nav" role="tablist">'
                    . '<li class="nav-item" role="presentation"><button class="nav-link active" id="t-1-tab" type="button" role="tab"'
                    . ' data-bs-toggle="tab" data-bs-target="#t-1" aria-controls="t-1" aria-selected="true">'
                    . '<i class="bi bi-windows" aria-hidden="true"></i> <span>A</span></button></li>',
                    'id="t-2-tab" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#t-2" aria-controls="t-2"'
                    . ' aria-selected="false" tabindex="-1"><span>B &amp; C</span></button></li></ul>'
                    . '<div class="tab-content wi-tabs-content">',
                    '<div id="t-1" class="tab-pane active wi-tab-pane" role="tabpanel" aria-labelledby="t-1-tab" tabindex="0">'
                    . '<div class="wi-tab-title"><i class="bi bi-windows" aria-hidden="true"></i> <span>A</span></div>',
                    '<div id="t-2" class="tab-pane wi-tab-pane" role="tabpanel"', '<h5 id="naglowek">Nagłówek</h5>'],
                ['wi-tab-title-visible', '<p>' . "\n" . '<div class="wi-tabs'],
            ],
            'zakładka poza <tabs>' => [
                '<tab title="X">y</tab>',
                ['<div class="wi-tab-pane"><div class="wi-tab-title wi-tab-title-visible"><span>X</span></div>'],
                ['role="tabpanel"'],
            ],
            'lista kroków' => [
                "<steps type=\"success\">\n  - Pobierz\n  - Zainstaluj\n</steps>\n<steps type=\"xxx\">\n  - A\n</steps>",
                ['<div class="wi-steps wi-steps-success"><ol role="list">', '<div class="wi-steps wi-steps-primary">'],
                ['<p>' . "\n" . '<div class="wi-steps'],
            ],
            // images from the DokuWiki test data (_test/data/media/wiki, 128×128 px)
            'obraz z podpisem: srcset 2×' => [
                '[{{wiki:dokuwiki-128.png?64|P}}]',
                ['srcset="', 'w=128&amp;h=128', ' 2x"', 'width="64"'],
            ],
            'obraz z podpisem: srcset z plikiem mniejszym niż 2×' => [
                '[{{wiki:dokuwiki-128.png?100|P}}]',
                ['srcset="', ' 1.28x"'],
                ['w=200'],
            ],
            'obraz z podpisem: bez srcset' => [
                '[{{wiki:dokuwiki-128.png?200|P}}] [{{wiki:test.svg?50|S}}] [{{wiki:dokuwiki-128.png|O}}]',
                ['<figure'],
                ['srcset'],
            ],
            'galeria' => [
                '{{gallery>wiki?64x64&showname}}',
                ['<div class="wi-gallery wi-gallery-full" style="--wi-gallery-size:64px" data-wi-gallery="g',
                    'class="wi-gallery-img"', 'srcset="', '>dokuwiki-128.png</a>'],
                ['<div class="wi-gallery-empty">'],
            ],
            'escapowanie atrybutów' => [
                '<callout title="&lt;script&gt;" color="red;background:url(x)" icon="bi x&quot;y">t</callout>'
                    . ' <text size="1px;color:red">t</text>',
                ['<h4 class="wi-callout-title">&lt;script&gt;</h4>'],
                ['<script>', 'background:url', 'color:red'],
            ],
        ];
    }

    /**
     * Bootstrap 5 HTML of the components
     *
     * @dataProvider provideSyntax
     */
    public function test_syntax(string $wiki, array $expected, array $unexpected = [])
    {
        $info = [];
        $html = p_render('xhtml', p_get_instructions($wiki), $info);

        foreach ($expected as $fragment) {
            $this->assertStringContainsString($fragment, $html);
        }
        foreach ($unexpected as $fragment) {
            $this->assertStringNotContainsString($fragment, $html);
        }
    }

    /**
     * "Insert element" button on the editor toolbar: list of elements in the dialog and the code built from them.
     * Every tag with all attributes from the form must be recognized by the parser (tag names and attributes in action.php
     * match the syntax patterns, e.g. <grid> without attributes).
     */
    public function test_toolbar()
    {
        $menu = [];
        \dokuwiki\Extension\Event::createAndTrigger('TOOLBAR_DEFINE', $menu);
        $buttons = array_values(array_filter($menu, static fn($b) => ($b['type'] ?? '') === 'bs5wrapper'));
        $this->assertCount(1, $buttons);

        $expected = [
            'panel' => 'panel', 'callout' => 'callout', 'alert' => 'alert', 'label' => 'label', 'button' => 'button',
            'text' => 'text', 'textblock' => 'textblock', 'copy' => 'copy', 'copyblock' => 'copyblock',
            'tooltip' => 'tooltip', 'grid' => 'grid', 'col' => 'column', 'nav' => 'nav', 'accordion' => 'accordion',
            'tabs' => 'tabs', 'tab' => 'tab', 'steps' => 'steps',
        ];
        $components = $buttons[0]['components'];
        $this->assertEquals(array_keys($expected), array_column($components, 'key'));

        foreach ($components as $component) {
            $attributes = '';
            foreach ($component['attributes'] as $attr) {
                $this->assertNotEquals($attr['name'], $attr['label']); // field description from the language file
                $value = $attr['type'] === 'boolean' ? 'true' : ($attr['values'][0] ?? 'x');
                $attributes .= ' ' . $attr['name'] . '="' . $value . '"';
            }
            $tag = $component['tag'];
            $calls = p_get_instructions("<$tag$attributes>\n{$component['sample']}\n</$tag>");
            $modes = [];
            foreach ($calls as $call) {
                if ($call[0] === 'plugin') $modes[] = $call[1][0];
            }
            $this->assertContains('bs5wrapper_' . $expected[$component['key']], $modes);
        }
    }

    /**
     * Page metadata: icons from attributes (icon subset of the template) and gallery sources (cache dependency)
     */
    public function test_metadata()
    {
        saveWikiText('bs5:meta', "<panel icon=\"bi bi-hdd\" title=\"T\">x</panel>\n<tab icon=\"bi bi-windows\">y</tab>\n"
            . "{{gallery>:wiki?recursive}}\n<copy>tekst do opisu</copy>", 'test');
        $meta = p_get_metadata('bs5:meta', 'plugin_bs5wrapper');
        $this->assertEquals(['hdd', 'windows'], $meta['icons']);
        $this->assertEquals([['src' => 'wiki', 'recursive' => true]], $meta['gallery']);
        $this->assertStringContainsString('tekst do opisu', p_get_metadata('bs5:meta', 'description abstract'));
    }

    /**
     * Gallery: the page depends on the namespace folder (new image without waiting for cachetime), nocache disables the cache
     */
    public function test_gallery_cache()
    {
        saveWikiText('bs5:gal', '{{gallery>:wiki}}', 'test');
        p_get_metadata('bs5:gal', 'plugin_bs5wrapper'); // metadata before the cache check, as when showing a page

        $cache = new \dokuwiki\Cache\CacheRenderer('bs5:gal', wikiFN('bs5:gal'), 'xhtml');
        $cache->storeCache('html');
        // page, configuration and test data were created in the same second as the cache file: make the cache file newer
        touch($cache->cache, time() + 30);
        clearstatcache();
        $this->assertTrue($cache->useCache());
        $this->assertContains(mediaFN('wiki'), $cache->depends['files']);

        touch(mediaFN('wiki'), time() + 60); // a new file in the namespace changes the folder time
        clearstatcache();
        $cache = new \dokuwiki\Cache\CacheRenderer('bs5:gal', wikiFN('bs5:gal'), 'xhtml');
        $this->assertFalse($cache->useCache());

        $info = [];
        p_render('xhtml', p_get_instructions('{{gallery>wiki?nocache}}'), $info);
        $this->assertFalse($info['cache']);
        $info = [];
        p_render('xhtml', p_get_instructions('{{gallery>wiki}}'), $info);
        $this->assertTrue($info['cache']);
    }

    /**
     * Cached instructions from before a plugin update (without attributes added later, e.g. level of a panel and nocache
     * of a gallery) are rendered without PHP warnings, with default values
     */
    public function test_old_instructions()
    {
        $calls = p_get_instructions("<panel title=\"T\">x</panel>\n<accordion>\n<panel title=\"A\">a</panel>\n</accordion>\n"
            . "<copy>c</copy>\n{{gallery>:wiki}}");
        foreach ($calls as &$call) {
            if ($call[0] !== 'plugin') continue;
            if (in_array($call[1][0], ['bs5wrapper_panel', 'bs5wrapper_copy'], true) && is_array($call[1][1][3] ?? null)) {
                unset($call[1][1][3]['level'], $call[1][1][3]['lang'], $call[1][1][3]['dir']);
            }
            if ($call[1][0] === 'bs5wrapper_gallery') unset($call[1][1][1]['nocache']);
        }
        unset($call);

        $warnings = [];
        set_error_handler(static function ($no, $msg) use (&$warnings) {
            $warnings[] = $msg;
            return true;
        }, E_WARNING | E_NOTICE);
        try {
            $info = [];
            $html = p_render('xhtml', $calls, $info);
        } finally {
            restore_error_handler();
        }
        $this->assertEquals([], $warnings);
        $this->assertStringContainsString('<h4 class="card-title">T</h4>', $html);
        $this->assertStringContainsString('<h4 class="accordion-header', $html);
        $this->assertStringContainsString('class="wi-gallery-img"', $html);
    }

    /**
     * The pl and en language files have the same keys
     */
    public function test_lang_keys()
    {
        $keys = static function (string $code): array {
            $lang = [];
            include __DIR__ . "/../lang/$code/lang.php";
            $result = array_keys($lang);
            sort($result);
            return $result;
        };
        $this->assertEquals($keys('en'), $keys('pl'));
    }
}
