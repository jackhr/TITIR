// Titi Rent-a-Car admin: small helpers, no libraries.
//
// Forms are sent in the background: the server answers exactly as for a normal submit (it redirects to the
// page to show, with a message), and that page's content is swapped in without a reload. The message appears
// as a toast. Anything unexpected falls back to a normal page load, so every form still works without this.
// A form with data-reload (log in) is always submitted normally.

(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

    // ---------------------------------------------------------------------------------------------------
    // Toasts

    function toastBox() {
        let box = $('.toasts');
        if (!box) {
            box = document.createElement('div');
            box.className = 'toasts';
            box.setAttribute('role', 'status');
            box.setAttribute('aria-live', 'polite');
            document.body.append(box);
        }
        return box;
    }

    function dismiss(el) {
        el.classList.add('is-leaving');
        setTimeout(() => el.remove(), 300);
    }

    /** Shows an existing .flash element (or a new message) as a toast. Errors stay until clicked. */
    function toast(flashOrText, type = 'ok') {
        let el = flashOrText;
        if (typeof flashOrText === 'string') {
            el = document.createElement('p');
            el.className = 'flash flash-' + type;
            el.textContent = flashOrText;
        }
        toastBox().append(el);
        el.title = 'Click to close';
        el.addEventListener('click', () => dismiss(el));
        if (!el.classList.contains('flash-error')) {
            setTimeout(() => el.isConnected && dismiss(el), 4000);
        }
    }

    // ---------------------------------------------------------------------------------------------------
    // Background form submits

    let busy = false;
    let swapped = false;   // set once a background submit has changed the address bar

    async function submitInBackground(form, submitter) {
        if (busy) return;
        const data = new FormData(form);
        if (submitter && submitter.name) data.append(submitter.name, submitter.value);
        form.setAttribute('aria-busy', 'true');
        if (submitter) submitter.disabled = true;
        await loadInBackground(form.action, { method: 'POST', body: data }, false);
        form.removeAttribute('aria-busy');
        if (submitter && submitter.isConnected) submitter.disabled = false;
    }

    /**
     * Fetches an admin page (a form's answer, or a link such as a sortable column heading) and swaps its content
     * in. keepScroll: stay where you are even when the address changes (sorting); otherwise a new address
     * starts at the top.
     */
    async function loadInBackground(url, options, keepScroll) {
        if (busy) return;
        busy = true;
        const scroll = window.scrollY;
        const focusKey = document.activeElement?.closest('[data-id]')?.dataset.id;

        try {
            const response = await fetch(url, { ...options, credentials: 'same-origin' });
            const type = response.headers.get('Content-Type') || '';
            if (!response.ok) {
                // Session ended, form expired, upload too large…: the server explains in plain text.
                toast(type.includes('text/plain') ? (await response.text()) : 'That did not save (error ' + response.status + '). Please reload the page and try again.', 'error');
                return;
            }
            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const main = $('.admin-main', doc);
            if (!main || !type.includes('text/html')) {
                window.location.href = response.url;   // not an admin page: let the browser handle it
                return;
            }

            const sameUrl = response.url === window.location.href;
            if (!sameUrl) {
                history.pushState({ adminSwap: true }, '', response.url);
                swapped = true;
            }
            document.title = doc.title;
            const header = $('.admin-header', doc);
            if (header) $('.admin-header').replaceWith(document.adoptNode(header));
            const flashes = $$('.flash', main).map((el) => el.remove() || el);
            $('.admin-main').replaceWith(document.adoptNode(main));
            init(document);
            flashes.forEach((el) => toast(el));
            window.scrollTo(0, sameUrl || keepScroll ? scroll : 0);
            if (focusKey) $(`[data-id="${CSS.escape(focusKey)}"] .drag-handle`)?.focus({ preventScroll: true });
        } catch (error) {
            toast('Could not reach the server. Check your connection and try again.', 'error');
        } finally {
            busy = false;
        }
    }

    // Links marked data-swap (column headings that sort a long list on the server) load without a reload.
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[data-swap]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (!window.fetch || !window.DOMParser || new URL(link.href).origin !== window.location.origin) return;
        event.preventDefault();
        loadInBackground(link.href, { method: 'GET' }, true);
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || event.defaultPrevented) return;
        if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
            event.preventDefault();
            return;
        }
        const background = (form.method || '').toLowerCase() === 'post'
            && !form.hasAttribute('data-reload')
            && !form.target
            && form.closest('.admin-main')
            && new URL(form.action, window.location.href).origin === window.location.origin
            && window.fetch && window.DOMParser;
        if (!background) return;
        event.preventDefault();
        submitInBackground(form, event.submitter);
    });

    // A page swapped in by a background submit has its own address; going back to it reloads it properly.
    window.addEventListener('popstate', () => { if (swapped) window.location.reload(); });


    // ---------------------------------------------------------------------------------------------------
    // Ordered lists ([data-sortable]: the fleets, FAQ, home page boxes, Antigua links). Drag an item by its
    // .drag-handle with mouse, pen or touch, or focus the handle and use the arrow keys. Each new order is posted
    // as order[] (the items' data-id, top first) through the hidden form named in data-order-form, which saves in
    // the background.

    function initSortable(root) {
        $$('[data-sortable]', root).forEach((box) => {
            const form = document.getElementById(box.dataset.orderForm || '');
            const items = () => [...box.children].filter((el) => el.dataset.id);
            const ids = () => items().map((el) => el.dataset.id);

            const renumber = () => items().forEach((el, i) => {
                const pos = $('.pos', el);
                if (pos) pos.textContent = String(i + 1);
            });

            let saveTimer = null;
            const save = (before) => {
                if (!form || ids().join() === before.join()) return;
                clearTimeout(saveTimer);
                saveTimer = setTimeout(() => {
                    $$('input[name="order[]"]', form).forEach((input) => input.remove());
                    ids().forEach((id) => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'order[]';
                        input.value = id;
                        form.append(input);
                    });
                    box.classList.add('is-saving');
                    form.requestSubmit();
                }, 400);
            };

            box.addEventListener('pointerdown', (event) => {
                const handle = event.target.closest('.drag-handle');
                if (!handle || event.button !== 0 || !box.contains(handle)) return;
                const item = handle.closest('[data-id]');
                if (!item || item.parentElement !== box) return;
                const before = ids();
                event.preventDefault();
                // Listen on the window, not the handle: moving the item in the page cancels any pointer capture.
                item.classList.add('is-dragging');
                document.body.classList.add('is-dragging');
                const move = (e) => {
                    if (e.pointerId !== event.pointerId) return;
                    const others = items().filter((el) => el !== item);
                    const next = others.find((el) => {
                        const r = el.getBoundingClientRect();
                        return e.clientY < r.top + r.height / 2;
                    });
                    if (next) {
                        if (item.nextElementSibling !== next) box.insertBefore(item, next);
                    } else {
                        const last = others[others.length - 1];
                        if (last && last.nextElementSibling !== item) last.after(item);
                    }
                    renumber();
                };
                const end = (e) => {
                    if (e.pointerId !== event.pointerId) return;
                    window.removeEventListener('pointermove', move);
                    window.removeEventListener('pointerup', end);
                    window.removeEventListener('pointercancel', end);
                    item.classList.remove('is-dragging');
                    document.body.classList.remove('is-dragging');
                    save(before);
                };
                window.addEventListener('pointermove', move);
                window.addEventListener('pointerup', end);
                window.addEventListener('pointercancel', end);
            });

            box.addEventListener('keydown', (event) => {
                const handle = event.target.closest('.drag-handle');
                if (!handle || (event.key !== 'ArrowUp' && event.key !== 'ArrowDown')) return;
                const item = handle.closest('[data-id]');
                if (!item || item.parentElement !== box) return;
                event.preventDefault();
                const list = items();
                const at = list.indexOf(item);
                const to = event.key === 'ArrowUp' ? at - 1 : at + 1;
                if (at < 0 || to < 0 || to >= list.length) return;
                const before = ids();
                if (to < at) list[to].before(item); else list[to].after(item);
                renumber();
                handle.focus();
                save(before);
            });
        });
    }

    // ---------------------------------------------------------------------------------------------------
    // Short tables (table[data-sort-table="<name>"]) sort in the browser by their column headings
    // (.th-sort[data-col], optional data-type="number" and data-first="desc"). A cell's data-sort-value is used
    // when given, otherwise its text. Ties keep the server's order. The choice is remembered in this browser.

    function initSortTables(root) {
        $$('table[data-sort-table]', root).forEach((table) => {
            const body = table.tBodies[0];
            if (!body) return;
            const storeKey = 'titi-admin-sort-' + table.dataset.sortTable;
            const rows = [...body.rows];
            rows.forEach((row, i) => { row.dataset.serverOrder = String(i); });
            const value = (row, col) => {
                const cell = row.cells[col];
                return cell ? (cell.dataset.sortValue ?? cell.textContent.trim()) : '';
            };
            let sort = null;
            try { sort = JSON.parse(localStorage.getItem(storeKey) || 'null'); } catch (e) { sort = null; }

            const apply = () => {
                const button = sort && $(`.th-sort[data-col="${Number(sort.col)}"]`, table);
                if (!button) sort = null;
                const number = button?.dataset.type === 'number';
                const sign = sort?.dir === 'desc' ? -1 : 1;
                [...body.rows].sort((a, b) => {
                    if (sort) {
                        const x = value(a, sort.col);
                        const y = value(b, sort.col);
                        const d = number ? (parseFloat(x) || 0) - (parseFloat(y) || 0)
                            : x.localeCompare(y, undefined, { numeric: true, sensitivity: 'base' });
                        if (d) return sign * d;
                    }
                    return a.dataset.serverOrder - b.dataset.serverOrder;
                }).forEach((row) => body.append(row));
                $$('.th-sort[data-col]', table).forEach((b) => {
                    const on = sort && b === button;
                    b.classList.toggle('current', !!on);
                    if (on) b.dataset.dir = sort.dir; else delete b.dataset.dir;
                    b.closest('th')?.setAttribute('aria-sort', on ? (sort.dir === 'desc' ? 'descending' : 'ascending') : 'none');
                });
            };

            table.addEventListener('click', (event) => {
                const button = event.target.closest('.th-sort[data-col]');
                if (!button) return;
                const col = Number(button.dataset.col);
                sort = sort && sort.col === col
                    ? { col, dir: sort.dir === 'asc' ? 'desc' : 'asc' }
                    : { col, dir: button.dataset.first === 'desc' ? 'desc' : 'asc' };
                try { localStorage.setItem(storeKey, JSON.stringify(sort)); } catch (e) { /* not remembered: fine */ }
                apply();
            });
            apply();
        });
    }

    // ---------------------------------------------------------------------------------------------------
    // Vehicle photo: show the chosen file in place of the current photo before saving.

    function initPhotoPreview(root) {
        $$('img[data-preview-for]', root).forEach((img) => {
            const input = document.getElementById(img.dataset.previewFor);
            if (!input) return;
            input.addEventListener('change', () => {
                const file = input.files[0];
                if (!file || !file.type.startsWith('image/')) return;
                const reader = new FileReader();
                reader.onload = () => { img.src = reader.result; };
                reader.readAsDataURL(file);
                const label = input.closest('label');
                if (label && label.firstChild) label.firstChild.textContent = file.name + ' ';
            });
        });
    }

    function init(root) {
        initSortable(root);
        initSortTables(root);
        initPhotoPreview(root);
        if (window.richEditors) window.richEditors.init(root);
    }

    document.addEventListener('DOMContentLoaded', () => init(document));
})();
