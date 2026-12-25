/*!
 * Bootstrap 5 Wrapper: <tooltip> tooltips, gallery image preview, copy buttons, tabs
 * and the "Insert element" dialog on the editor toolbar
 *
 * PHP creates all HTML of the components. On pages the script starts bootstrap.Tooltip (Bootstrap 5 of the template)
 * and a Bootstrap modal for {{gallery>…}}, without jQuery plugins in the Bootstrap 3 style.
 * Without JS the browser tooltip from the title attribute remains and a gallery thumbnail opens the image details page.
 *
 * In the editor the "Insert element" button (defined in action.php, type bs5wrapper) opens a <dialog>: choice of the
 * element, form with its attributes, content (selected text or a sample) and a preview of the code.
 * "Insert" puts the code at the cursor or replaces the selection.
 *
 * License  GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * Based on the bootswrapper plugin by Giuseppe Di Terlizzi
 */
(function () {
    'use strict';

    // DokuWiki loads this file (lib/exe/js.php) before bootstrap.bundle.min.js (both deferred)
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.bootstrap || !window.bootstrap.Tooltip) return;
        document.querySelectorAll('.wi-tooltip[data-bs-toggle="tooltip"]').forEach(function (el) {
            window.bootstrap.Tooltip.getOrCreateInstance(el);
        });
    });

    /* ------------------------------------------------------------------ */
    /* Gallery {{gallery>…}}: image preview in a Bootstrap modal */
    /* (syntax/gallery.php). One window per page, created on the first */
    /* click. Without JS and with Ctrl/⌘/Shift the link works */
    /* as usual (image details page). */

    var lightbox = null;

    function lbText(key) {
        var lang = (window.LANG && LANG.plugins && LANG.plugins.bs5wrapper) || {};
        return lang[key] || key;
    }

    function lightboxCreate() {
        var modal = el('div', {
            'class': 'modal fade wi-lightbox', id: 'wi-lightbox', tabindex: '-1',
            'aria-labelledby': 'wi-lightbox-caption', 'aria-hidden': 'true'
        });
        var dialog = el('div', {'class': 'modal-dialog modal-dialog-centered modal-xl'});
        var content = el('div', {'class': 'modal-content'});

        var header = el('div', {'class': 'modal-header'});
        var caption = el('h2', {'class': 'modal-title wi-lightbox-caption', id: 'wi-lightbox-caption'});
        var counter = el('span', {'class': 'wi-lightbox-counter'});
        var close = el('button', {
            type: 'button', 'class': 'btn-close', 'data-bs-dismiss': 'modal', 'aria-label': lbText('lb_close')
        });
        header.appendChild(caption);
        header.appendChild(counter);
        header.appendChild(close);

        var body = el('div', {'class': 'modal-body wi-lightbox-body'});
        var img = el('img', {'class': 'wi-lightbox-img', alt: ''});
        var prev = el('button', {type: 'button', 'class': 'wi-lightbox-nav wi-lightbox-prev', 'aria-label': lbText('lb_prev')});
        var next = el('button', {type: 'button', 'class': 'wi-lightbox-nav wi-lightbox-next', 'aria-label': lbText('lb_next')});
        prev.appendChild(el('i', {'class': 'bi bi-chevron-left', 'aria-hidden': 'true'}));
        next.appendChild(el('i', {'class': 'bi bi-chevron-right', 'aria-hidden': 'true'}));
        body.appendChild(prev);
        body.appendChild(img);
        body.appendChild(next);

        var footer = el('div', {'class': 'modal-footer wi-lightbox-footer'});
        var details = el('a', {'class': 'wi-lightbox-details'});
        details.appendChild(el('i', {'class': 'bi bi-info-circle', 'aria-hidden': 'true'}));
        details.appendChild(document.createTextNode(' ' + lbText('lb_details')));
        footer.appendChild(details);

        content.appendChild(header);
        content.appendChild(body);
        content.appendChild(footer);
        dialog.appendChild(content);
        modal.appendChild(dialog);
        document.body.appendChild(modal);

        var lb = {
            modal: modal, instance: window.bootstrap.Modal.getOrCreateInstance(modal),
            img: img, caption: caption, counter: counter, details: details, prev: prev, next: next,
            links: [], index: 0, opener: null
        };

        prev.addEventListener('click', function () { lightboxShow(lb.index - 1); });
        next.addEventListener('click', function () { lightboxShow(lb.index + 1); });
        modal.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') { lightboxShow(lb.index - 1); e.preventDefault(); }
            if (e.key === 'ArrowRight') { lightboxShow(lb.index + 1); e.preventDefault(); }
        });
        // horizontal swipe on phones
        var touchX = null;
        body.addEventListener('touchstart', function (e) { touchX = e.changedTouches[0].clientX; }, {passive: true});
        body.addEventListener('touchend', function (e) {
            if (touchX === null) return;
            var dx = e.changedTouches[0].clientX - touchX;
            touchX = null;
            if (Math.abs(dx) > 50) lightboxShow(lb.index + (dx < 0 ? 1 : -1));
        });
        // focus returns to the thumbnail that opened the window
        modal.addEventListener('hidden.bs.modal', function () {
            lb.img.removeAttribute('src');
            if (lb.opener) lb.opener.focus();
        });
        return lb;
    }

    function lightboxShow(index) {
        var lb = lightbox;
        var count = lb.links.length;
        lb.index = (index + count) % count;
        var link = lb.links[lb.index];
        var title = link.getAttribute('data-wi-caption') || '';
        lb.img.src = link.getAttribute('data-wi-src');
        lb.img.alt = title;
        lb.caption.textContent = title;
        lb.counter.textContent = count > 1
            ? lbText('lb_counter').replace('%1', lb.index + 1).replace('%2', count) : '';
        lb.details.href = link.getAttribute('href');
        lb.prev.hidden = lb.next.hidden = count < 2;
        // preload the next image
        if (count > 1) (new Image()).src = lb.links[(lb.index + 1) % count].getAttribute('data-wi-src');
    }

    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        var link = e.target.closest ? e.target.closest('[data-wi-gallery] a.wi-gallery-link[data-wi-src]') : null;
        if (!link || !window.bootstrap || !window.bootstrap.Modal) return;
        e.preventDefault();
        if (!lightbox) lightbox = lightboxCreate();
        var gallery = link.closest('[data-wi-gallery]');
        lightbox.links = Array.prototype.slice.call(gallery.querySelectorAll('a.wi-gallery-link[data-wi-src]'));
        lightbox.opener = link;
        lightboxShow(lightbox.links.indexOf(link));
        lightbox.instance.show();
    });

    /* ------------------------------------------------------------------ */
    /* Copyable text <copy> and <COPY> (syntax/copy.php) */
    /* Clipboard API (only https or localhost), otherwise a selection */
    /* in a hidden field and the copy command. A shared aria-live region */
    /* announces the result and the button icon changes to a check mark. */

    function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(text);
        return new Promise(function (resolve, reject) {
            // select() moves focus to the field: return it to the button (keyboard users do not lose their place)
            var focused = document.activeElement;
            var area = document.createElement('textarea');
            area.value = text;
            area.setAttribute('readonly', '');
            area.style.position = 'fixed';
            area.style.top = '0';
            area.style.opacity = '0';
            document.body.appendChild(area);
            area.select();
            var ok = false;
            try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
            area.remove();
            if (focused && focused.focus) focused.focus();
            if (ok) resolve(); else reject(new Error('copy'));
        });
    }

    function copyStatus(message) {
        var region = document.getElementById('wi-copy-status');
        if (!region) {
            region = el('div', {id: 'wi-copy-status', 'class': 'visually-hidden', 'aria-live': 'polite'});
            document.body.appendChild(region);
        }
        region.textContent = '';
        // new text after a moment: screen readers announce it again when the same text is copied once more
        setTimeout(function () { region.textContent = message; }, 50);
    }

    document.addEventListener('click', function (e) {
        var button = e.target.closest ? e.target.closest('.wi-copy .wi-copy-btn') : null;
        if (!button) return;
        var source = button.parentNode.querySelector('.wi-copy-text');
        if (!source) return;
        var icon = button.querySelector('.bi');
        copyText(source.textContent).then(function () {
            button.classList.add('wi-copied');
            if (icon) icon.className = 'bi bi-check2';
            copyStatus(button.getAttribute('data-wi-copied') || '');
            clearTimeout(button.wiCopyTimer);
            button.wiCopyTimer = setTimeout(function () {
                button.classList.remove('wi-copied');
                if (icon) icon.className = 'bi bi-clipboard';
            }, 2000);
        }, function () {
            copyStatus(lbText('copy_failed'));
            // text selected: Ctrl+C is enough
            var range = document.createRange();
            range.selectNodeContents(source);
            var selection = window.getSelection();
            selection.removeAllRanges();
            selection.addRange(range);
        });
    });

    /* ------------------------------------------------------------------ */
    /* Tabs <tabs> (syntax/tabs.php): switching is done by */
    /* Bootstrap (data-bs-toggle="tab"). Here: a link or URL #anchor */
    /* to a place in a closed tab (also a nested one) opens it, */
    /* e.g. a table of contents item with a heading in the second tab. */

    function openTabsFor(target) {
        if (!target || !target.closest || !window.bootstrap || !window.bootstrap.Tab) return false;
        var panes = [];
        var pane = target.closest('.wi-tabs-content > .tab-pane');
        while (pane) {
            panes.unshift(pane);
            pane = pane.parentElement.closest('.wi-tabs-content > .tab-pane');
        }
        var opened = false;
        panes.forEach(function (item) {
            if (item.classList.contains('active')) return;
            var button = document.getElementById(item.id + '-tab');
            if (!button) return;
            window.bootstrap.Tab.getOrCreateInstance(button).show();
            opened = true;
        });
        return opened;
    }

    function targetOf(hash) {
        if (!hash || hash.length < 2) return null;
        try {
            return document.getElementById(decodeURIComponent(hash.slice(1)));
        } catch (e) {
            return null;
        }
    }

    function openTabsFromHash() {
        var target = targetOf(window.location.hash);
        if (openTabsFor(target)) target.scrollIntoView();
    }

    document.addEventListener('DOMContentLoaded', openTabsFromHash);
    window.addEventListener('hashchange', openTabsFromHash);
    // clicking the same #anchor does not change the URL (no hashchange): the tab opens before scrolling
    document.addEventListener('click', function (e) {
        var link = e.target.closest ? e.target.closest('a[href^="#"]') : null;
        if (link && !link.hasAttribute('data-bs-toggle')) openTabsFor(targetOf(link.getAttribute('href')));
    });

    /* ------------------------------------------------------------------ */
    /* "Insert element" dialog */

    var ID = 'bs5wrapper__dialog';
    var state = null;

    /**
     * DOM element: attributes through setAttribute, text through textContent (data is never used as HTML)
     */
    function el(tag, attrs, text) {
        var node = document.createElement(tag);
        if (attrs) {
            Object.keys(attrs).forEach(function (name) {
                if (attrs[name] === null || attrs[name] === false) return;
                node.setAttribute(name, attrs[name] === true ? '' : attrs[name]);
            });
        }
        if (text !== undefined && text !== null) node.textContent = text;
        return node;
    }

    function format(pattern, value) {
        return String(pattern || '%s').replace('%s', value);
    }

    /**
     * Attribute value in quotes: the parser (SyntaxBase::parseTag) decodes entities,
     * so quotes and angle brackets do not break the tag
     */
    function encodeValue(value) {
        return String(value)
            .replace(/&(?=#?[A-Za-z0-9]+;)/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function valueLabel(value) {
        var names = state.lang.values || {};
        return names[value] ? value + ' – ' + names[value] : value;
    }

    /**
     * Form fields for an attribute; returns the field description used to build the code
     */
    function buildField(attr, box) {
        var id = ID + '-attr-' + attr.name;
        var wrap = el('div', {'class': 'wi-wrapper-field'});
        var hintId = attr.hint ? id + '-hint' : null;
        var input;
        var labelText = attr.label + (attr.required ? ' (' + state.lang.tb_required + ')' : '');

        if (attr.type === 'boolean') {
            wrap.className += ' form-check';
            input = el('input', {
                type: 'checkbox', id: id, 'class': 'form-check-input', 'aria-describedby': hintId
            });
            input.checked = attr['default'] === true;
            var check = el('label', {'class': 'form-check-label', 'for': id}, labelText + ' ');
            check.appendChild(el('code', null, attr.name));
            wrap.appendChild(input);
            wrap.appendChild(check);
        } else {
            var label = el('label', {'class': 'form-label', 'for': id}, labelText + ' ');
            label.appendChild(el('code', null, attr.name));
            wrap.appendChild(label);

            if (attr.values && attr.values.length) {
                input = el('select', {id: id, 'class': 'form-select form-select-sm', 'aria-describedby': hintId});
                input.appendChild(el('option', {value: ''},
                    attr['default'] !== '' ? format(state.lang.tb_default, valueLabel(attr['default'])) : state.lang.tb_none));
                attr.values.forEach(function (value) {
                    if (value === attr['default']) return;
                    input.appendChild(el('option', {value: value}, valueLabel(value)));
                });
                wrap.appendChild(input);
            } else {
                input = el('input', {
                    type: 'text', id: id, 'class': 'form-control form-control-sm', spellcheck: 'false',
                    autocomplete: 'off', required: attr.required, 'aria-describedby': hintId,
                    list: attr.name === 'icon' ? ID + '-icons' : null
                });
                if (attr.name === 'icon') {
                    var group = el('div', {'class': 'wi-wrapper-icon'});
                    var preview = el('i', {'aria-hidden': 'true'});
                    group.appendChild(input);
                    group.appendChild(preview);
                    wrap.appendChild(group);
                    input.addEventListener('input', function () {
                        preview.className = input.value.split(/\s+/).filter(function (token) {
                            return /^[A-Za-z0-9_-]+$/.test(token);
                        }).join(' ');
                    });
                } else {
                    wrap.appendChild(input);
                }
            }
        }
        if (attr.hint) wrap.appendChild(el('div', {id: hintId, 'class': 'form-text'}, attr.hint));
        box.appendChild(wrap);
        return {name: attr.name, type: attr.type, input: input};
    }

    /**
     * Form of the chosen element (starts with default values)
     */
    function showComponent(key) {
        var comp = state.components.filter(function (c) { return c.key === key; })[0] || state.components[0];
        var previousSample = state.comp ? state.comp.sample : null;
        state.comp = comp;

        state.list.querySelectorAll('button').forEach(function (button) {
            button.setAttribute('aria-pressed', button.getAttribute('data-key') === comp.key ? 'true' : 'false');
        });
        state.heading.textContent = comp.label;
        state.desc.textContent = comp.desc;

        state.fieldsBox.textContent = '';
        state.fields = [];
        var main = el('div', {'class': 'wi-wrapper-fields'});
        var more = el('details', {'class': 'wi-wrapper-more'});
        more.appendChild(el('summary', null, state.lang.tb_more));
        comp.attributes.forEach(function (attr) {
            state.fields.push(buildField(attr, attr.advanced ? more : main));
        });
        state.fieldsBox.appendChild(main);
        state.fieldsBox.appendChild(more);

        // content: selected text; a sample replaces only an untouched sample of the previous element
        var content = state.content.value;
        if (state.selected === '' && (content === '' || content === previousSample)) {
            state.content.value = comp.sample;
        }
        updatePreview();
    }

    function buildCode() {
        var comp = state.comp;
        var code = '<' + comp.tag;
        state.fields.forEach(function (field) {
            if (field.type === 'boolean') {
                if (field.input.checked) code += ' ' + field.name + '="true"';
                return;
            }
            var value = field.input.value.trim();
            if (value !== '') code += ' ' + field.name + '="' + encodeValue(value) + '"';
        });
        code += '>';
        var body = state.content.value;
        if (comp.block) {
            body = body.replace(/^\n+/, '').replace(/\n+$/, '');
            return code + '\n' + body + '\n</' + comp.tag + '>';
        }
        return code + body + '</' + comp.tag + '>';
    }

    function updatePreview() {
        state.preview.textContent = buildCode();
    }

    function insertCode() {
        var textarea = document.getElementById(state.edid);
        var selection = state.selection;
        var code = buildCode();
        if (state.comp.block) {
            // block tag on separate lines
            var before = textarea.value.substring(0, selection.start);
            var after = textarea.value.substring(selection.end);
            if (before !== '' && before.slice(-1) !== '\n') code = '\n' + code;
            if (after.charAt(0) !== '\n') code += '\n';
        }
        state.dialog.close();
        pasteText(selection, code, {nosel: true});
        if (window.jQuery) jQuery(textarea).trigger('change'); // DokuWiki editor: text changed
    }

    function buildDialog(props) {
        var lang = props.lang || {};
        state = {
            lang: lang, components: props.components, comp: null, fields: [], selected: '', edid: null,
            selection: null, button: null
        };

        var dialog = el('dialog', {id: ID, 'class': 'wi-wrapper-dialog', 'aria-labelledby': ID + '-title'});
        var form = el('form', {method: 'dialog', 'class': 'wi-wrapper-form'});

        var header = el('div', {'class': 'wi-wrapper-header'});
        header.appendChild(el('h2', {id: ID + '-title'}, lang.tb_title));
        var closeButton = el('button', {type: 'button', 'class': 'btn-close', 'aria-label': lang.close});
        header.appendChild(closeButton);

        var body = el('div', {'class': 'wi-wrapper-body'});
        var list = el('div', {'class': 'wi-wrapper-list', role: 'group', 'aria-label': lang.tb_components});
        props.components.forEach(function (comp) {
            var button = el('button', {
                type: 'button', 'class': 'btn btn-sm btn-outline-secondary', 'data-key': comp.key,
                'aria-pressed': 'false', title: comp.desc
            }, comp.label);
            list.appendChild(button);
        });

        var main = el('div', {'class': 'wi-wrapper-main'});
        var heading = el('h3', {'class': 'wi-wrapper-heading'});
        var desc = el('p', {'class': 'wi-wrapper-desc'});
        var fieldsBox = el('div');
        var contentWrap = el('div', {'class': 'wi-wrapper-field'});
        contentWrap.appendChild(el('label', {'class': 'form-label', 'for': ID + '-content'}, lang.tb_content));
        var content = el('textarea', {
            id: ID + '-content', 'class': 'form-control form-control-sm', rows: '4', spellcheck: 'false',
            'aria-describedby': ID + '-content-hint'
        });
        contentWrap.appendChild(content);
        contentWrap.appendChild(el('div', {id: ID + '-content-hint', 'class': 'form-text'}, lang.tb_content_hint));
        var previewWrap = el('div', {'class': 'wi-wrapper-preview'});
        previewWrap.appendChild(el('div', {'class': 'form-label', id: ID + '-preview-label'}, lang.tb_preview));
        var preview = el('pre', {'aria-labelledby': ID + '-preview-label'});
        previewWrap.appendChild(preview);
        [heading, desc, fieldsBox, contentWrap, previewWrap].forEach(function (node) { main.appendChild(node); });
        body.appendChild(list);
        body.appendChild(main);

        var footer = el('div', {'class': 'wi-wrapper-footer'});
        var resetButton = el('button', {type: 'button', 'class': 'btn btn-sm btn-outline-secondary'}, lang.tb_reset);
        var cancelButton = el('button', {type: 'button', 'class': 'btn btn-sm btn-outline-secondary'}, lang.tb_cancel);
        var insertButton = el('button', {type: 'submit', 'class': 'btn btn-sm btn-primary'}, lang.tb_insert);
        [resetButton, cancelButton, insertButton].forEach(function (node) { footer.appendChild(node); });

        var icons = el('datalist', {id: ID + '-icons'});
        (props.icons || []).forEach(function (icon) { icons.appendChild(el('option', {value: icon})); });

        [header, body, footer, icons].forEach(function (node) { form.appendChild(node); });
        dialog.appendChild(form);
        document.body.appendChild(dialog);

        state.dialog = dialog;
        state.list = list;
        state.heading = heading;
        state.desc = desc;
        state.fieldsBox = fieldsBox;
        state.content = content;
        state.preview = preview;

        list.addEventListener('click', function (e) {
            var button = e.target.closest('button[data-key]');
            if (button) showComponent(button.getAttribute('data-key'));
        });
        form.addEventListener('input', updatePreview);
        form.addEventListener('change', updatePreview);
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            insertCode();
        });
        closeButton.addEventListener('click', function () { dialog.close(); });
        cancelButton.addEventListener('click', function () { dialog.close(); });
        resetButton.addEventListener('click', function () {
            state.content.value = state.selected !== '' ? state.selected : '';
            var key = state.comp.key;
            state.comp = null;
            showComponent(key);
        });
        // click on the backdrop outside of the dialog
        dialog.addEventListener('click', function (e) {
            if (e.target === dialog) dialog.close();
        });
        dialog.addEventListener('close', function () {
            if (state.button) state.button.setAttribute('aria-expanded', 'false');
        });
    }

    function openDialog(props, edid, button) {
        var textarea = document.getElementById(edid);
        if (!textarea) return;
        if (!state) buildDialog(props);
        state.edid = edid;
        state.button = button;
        state.selection = DWgetSelection(textarea);
        state.selected = state.selection.getText();
        state.content.value = state.selected;
        var key = state.comp ? state.comp.key : props.components[0].key;
        state.comp = null;
        showComponent(key);
        state.dialog.showModal();
        button.setAttribute('aria-expanded', 'true');
        var pressed = state.list.querySelector('button[aria-pressed="true"]');
        if (pressed) pressed.focus();
    }

    /**
     * Editor toolbar button of the type bs5wrapper (lib/scripts/toolbar.js calls addBtnAction + type)
     *
     * @return {string} edid: add the button without an additional element; empty string: no button
     */
    window.addBtnActionBs5wrapper = function ($btn, props, edid) {
        if (typeof window.HTMLDialogElement !== 'function' || !props.components || !props.components.length) {
            return '';
        }
        $btn.attr('aria-haspopup', 'dialog');
        $btn.on('click', function (e) {
            e.preventDefault();
            openDialog(props, edid, $btn[0]);
        });
        return edid;
    };
})();
