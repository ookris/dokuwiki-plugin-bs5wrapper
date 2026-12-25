# Bootstrap 5 Wrapper Plugin for DokuWiki

Bootstrap **5.3** components in wiki pages. Based on the
[Bootstrap Wrapper plugin](https://www.dokuwiki.org/plugin:bootswrapper) (bootswrapper) by Giuseppe Di Terlizzi:
the tags and attributes are the same, the HTML is written for Bootstrap 5. This is an independent project,
not an official new version of bootswrapper.

## Screenshots

!["Insert element" dialog in the editor](https://raw.githubusercontent.com/ookris/dokuwiki-plugin-bs5wrapper/main/.github/screenshots/01-editor-dialog.png)

![Callouts, alerts, labels and text styles](https://raw.githubusercontent.com/ookris/dokuwiki-plugin-bs5wrapper/main/.github/screenshots/04-callouts-alerts-labels.png)

![Panels in a grid and an accordion](https://raw.githubusercontent.com/ookris/dokuwiki-plugin-bs5wrapper/main/.github/screenshots/05-panels-grid-accordion.png)

![Buttons, tabs, steps, text to copy and a tooltip](https://raw.githubusercontent.com/ookris/dokuwiki-plugin-bs5wrapper/main/.github/screenshots/06-buttons-tabs-steps-copy.png)

![Image gallery and an image with a caption](https://raw.githubusercontent.com/ookris/dokuwiki-plugin-bs5wrapper/main/.github/screenshots/07-gallery-image.png)

More screenshots (preview, gallery window, dark theme):
[.github/screenshots](https://github.com/ookris/dokuwiki-plugin-bs5wrapper/tree/main/.github/screenshots).

## Requirements

- DokuWiki 2026-07-14 "Mort" (the release it was developed and tested with),
- a template that loads Bootstrap 5 (CSS and JavaScript) and Bootstrap Icons. It was designed for the
  [bootstrap5 template](https://www.dokuwiki.org/template:bootstrap5), which also provides the full look of the
  components. The plugin does not load Bootstrap itself.

**Do not enable it together with bootswrapper, imagebox, gallery or iframe**: they use the same syntax.

## Installation

Use the Extension Manager, or unpack the archive into `lib/plugins/` so that the folder is called `bs5wrapper`.

## Components

| Syntax | Component |
|---|---|
| `<panel type="…" title="…" subtitle="…" footer="…" icon="bi bi-…" no-body="true" level="2–6">` | card with a header and a footer |
| `<accordion collapsed="true">` with `<panel title="…">` inside | accordion, first item open unless `collapsed` |
| `<callout type="…" title="…" icon="true\|bi bi-…" color="…">` | highlighted box with an icon |
| `<alert type="…" dismiss="true" icon="bi bi-…">` | message, optionally with a close button |
| `<label type="…" icon="…">`, block `<LABEL>` | badge |
| `<text type="…" size="…" background="…" transform="…">` | text color, size, background |
| `<TEXT align="…">` | text block with alignment |
| `<button type="…" size="lg\|sm\|xs" icon="…" block="true" disabled="true">[[…]]</button>`, `<btn>` | link styled as a button |
| `<grid>` / `<row>` with `<col xs\|sm\|md\|lg="N">` | columns |
| `<nav type="pills\|tabs" stacked="true" justified="true">` around a list | navigation |
| `<tooltip placement="…" title="…" html="true">` | tooltip |
| `<tabs>` with `<tab title="…" icon="…" id="…">` | tabs (new) |
| `<steps type="…">` around an ordered list | numbered steps (new) |
| `<copy>text</copy>`, block `<COPY>…</COPY>` | text with a copy button (new) |

Common attributes: `id`, `class`, `lang`, `dir`. Icons: [Bootstrap Icons](https://icons.getbootstrap.com/), e.g. `bi bi-house`.

Compatible with the syntax of other plugins:

| Syntax | Component |
|---|---|
| `[{{image.png?200\|caption}}]` | image with a caption (imagebox) |
| `{{gallery>namespace?200x200&lightbox&showtitle}}` | image gallery with a preview window (gallery) |
| `{{url>address width,height noborder noscroll fullscreen left/right\|title}}` | embedded page (iframe); new: `16x9`, `4x3`, `21x9`, `1x1` |

Gallery options: `WxH` (thumbnails, default 150x150), `WXH` (preview, default 1600X1200), name pattern with `*`,
`N` (columns), `=N` (limit), `+N` (offset), `lightbox`, `crop` (both on by default, off with the `no` prefix), `showtitle`,
`showname`, `direct`, `recursive`, `reverse`, `titlesort`, `datesort`, `modsort`, `left`, `right`, `center`, `full`,
`nocache`. Not supported: `random`, `~N`, RSS feeds. Frames accept only `http(s)://` and `//` addresses.

## Editor

The "Insert element" button on the editor toolbar opens a dialog with a form for the attributes of every component
and a preview of the code.

## Differences from bootswrapper

- Only the components listed above. Others (`well`, `jumbotron`, `carousel`, `modal`, `popover`, `pane`, `collapse`,
  `progress`, macros such as `~~CLEARFIX~~`) are not included; their tags show up as text.
- Attribute values are always escaped, classes and icons are limited to safe characters, there is no `style` attribute.
- PHP creates the HTML of the components, not a script after the page loads.
- Icons come from Bootstrap Icons; Glyphicons and Font Awesome classes have to be replaced.
- `<nav>` does not support nested lists.
- Tooltip titles are plain text; `html="true"` allows wiki syntax.

## Tests

`_test/general.test.php` (PHPUnit in the DokuWiki test environment); see the header of the file.

## License

GPL 2, see `LICENSE`. Authors: `AUTHORS.md`.
