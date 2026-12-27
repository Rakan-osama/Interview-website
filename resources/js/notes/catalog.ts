import Sortable from 'sortablejs';
let root,
    state,
    controller,
    timer,
    drawer = false,
    selecting = false,
    all = false;
const selected = new Set(),
    excluded = new Set();
const $ = (selector, parent = root) => parent.querySelector(selector);
const $$ = (selector, parent = root) => Array.from(parent.querySelectorAll(selector));
const node = (tag, cls = '', text = '') => {
    const e = document.createElement(tag);
    e.className = cls;
    e.textContent = text;
    return e;
};
function action(text, fn, cls = '') {
    const b = node('button', cls, text);
    b.type = 'button';
    b.onclick = () => run(fn);
    return b;
}
function notify(message) {
    document.querySelector('.nl-toast')?.remove();
    const t = node('div', 'nl-toast', message);
    t.setAttribute('role', 'status');
    document.body.append(t);
    setTimeout(() => t.remove(), 4500);
}
async function run(fn) {
    try {
        await fn();
    } catch (e) {
        if (e.name === 'AbortError') return;
        const alert = document.querySelector('.nl-dialog[open] [role=alert]');
        if (alert) {
            alert.textContent = e.message;
            alert.scrollIntoView({ block: 'nearest' });
        } else notify(e.message);
    }
}
async function api(resource, body, raw = false) {
    const res = await fetch('/notes/' + resource, {
        method: body ? 'POST' : 'GET',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
        },
        body: body ? JSON.stringify(body) : undefined,
    });
    if (!res.ok) {
        const data = await res.json().catch(() => ({}));
        throw Error(
            Object.values(data.errors || {}).flat()[0] ||
                data.message ||
                'Unable to save. Refresh and try again.',
        );
    }
    return raw ? res : res.json();
}
const post = (resource, data) => api('library/' + resource, data);
let prefQueue = Promise.resolve();
function remember(patch) {
    Object.assign(state.prefs, patch);
    prefQueue = prefQueue.catch(() => {}).then(() => post('preferences', patch));
    return prefQueue;
}
function reset() {
    selecting = false;
    all = false;
    selected.clear();
    excluded.clear();
}
function filterURL(patch, replace = false) {
    const u = new URL(replace ? '/notes' : location.href, location.origin);
    u.searchParams.delete('page');
    for (const [key, value] of Object.entries(patch)) {
        for (const old of [...u.searchParams.keys()])
            if (old === key || old.startsWith(key + '[')) u.searchParams.delete(old);
        if (Array.isArray(value)) value.forEach((x) => u.searchParams.append(key + '[]', String(x)));
        else if (value !== '' && value != null) u.searchParams.set(key, String(value));
    }
    return u;
}
async function refresh(url = location.href, mode = 'replace', keep = true, focus = false) {
    clearTimeout(timer);
    controller?.abort();
    const current = (controller = new AbortController());
    root.ariaBusy = 'true';
    const left = $('#nl-side').scrollTop;
    try {
        await prefQueue.catch(() => {});
        const res = await fetch(url, {
            headers: { Accept: 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
            signal: current.signal,
        });
        if (!res.ok || res.redirected)
            throw Error('Could not load this view. Check your filters or refresh.');
        const next = new DOMParser().parseFromString(await res.text(), 'text/html').querySelector('#catalog');
        if (!next) throw Error('Please refresh and sign in.');
        if (current !== controller) return;
        if (!keep) reset();
        if (mode === 'push') history.pushState({}, '', url);
        if (mode === 'replace') history.replaceState({}, '', url);
        const active = focus || document.activeElement === $('.nl-search input');
        root.replaceWith(next);
        mount();
        $('#nl-side').scrollTop = left;
        if (active) {
            const input = $('.nl-search input');
            input.focus({ preventScroll: true });
            input.setSelectionRange(input.value.length, input.value.length);
        }
    } finally {
        if (controller === current) root.ariaBusy = 'false';
    }
}
const filter = (patch, replace = false) => refresh(filterURL(patch, replace), 'push', false);
function popup(title, submit = '', save = null) {
    document.querySelector('.nl-dialog')?.close();
    const d = node('dialog', 'nl-dialog'),
        header = node('header'),
        form = node('form'),
        footer = node('footer'),
        err = node('p');
    const close = () => d.close();
    const x = action('×', close);
    x.ariaLabel = 'Close';
    x.style.fontSize = '22px';
    header.append(node('h2', '', title), x);
    d.ariaLabel = title;
    err.setAttribute('role', 'alert');
    d.append(header, form, err, footer);
    d.addEventListener('close', () => d.remove());
    d.onclick = (e) => {
        if (
            e.target === d &&
            (e.clientX < d.getBoundingClientRect().left || e.clientX > d.getBoundingClientRect().right)
        )
            close();
    };
    if (save) {
        const ok = node('button', 'nl-submit', submit);
        ok.type = 'submit';
        form.id = 'nl-form';
        ok.setAttribute('form', form.id);
        footer.append(ok);
        form.onsubmit = (e) => {
            e.preventDefault();
            run(async () => {
                if (ok.disabled) return;
                ok.disabled = true;
                try {
                    await save(Object.fromEntries(new FormData(form)), close, form);
                } finally {
                    ok.disabled = false;
                }
            });
        };
    }
    document.body.append(d);
    d.showModal();
    const add = (label, key, value = '', options = null, container = form) => {
        const wrap = node('label', '', label);
        const el = node(options && typeof options === 'object' ? 'select' : 'input');
        el.name = key;
        el.ariaLabel = label;
        if (el.tagName === 'SELECT') {
            for (const [v, name] of Object.entries(options)) el.add(new Option(name, v));
            if ('' in options) el.prepend(el.querySelector('option[value=""]'));
        } else el.type = options || 'text';
        el.value = value ?? '';
        wrap.append(el);
        container.append(wrap);
        return el;
    };
    const option = (label, fn, danger = false) =>
        form.append(action(label, fn, 'nl-option' + (danger ? ' danger' : '')));
    const link = (label, url) => {
        const a = node('a', 'nl-option', label);
        a.href = url;
        form.append(a);
    };
    const help = (text) => form.append(node('p', 'nl-help', text));
    return { d, form, footer, add, help, option, link, close };
}
function checks(form, title, key, options, active = []) {
    const group = node('fieldset'),
        grid = node('div', 'nl-checks');
    group.append(node('strong', '', title), grid);
    for (const [value, name] of Object.entries(options)) {
        const label = node('label'),
            el = node('input');
        el.type = 'checkbox';
        el.name = key;
        el.ariaLabel = name;
        el.value = value;
        el.checked = active.map(String).includes(value);
        label.append(el, document.createTextNode(name));
        grid.append(label);
    }
    form.append(group);
}
const tagOptions = () => Object.fromEntries(state.tags.map((t) => [t.id, t.name]));
const folderOptions = () => Object.fromEntries(state.folders.map((t) => [t.id, t.path]));
function filters() {
    const f = state.filters;
    const p = popup('Filter notes', 'Apply filters', async (data, close, form) => {
        const fields = new FormData(form);
        data.tags = fields.getAll('tags');
        if (!data.tags.length) data.match = '';
        if (!data.from && !data.to) data.date = '';
        if (!data.collection) data.direct = '';
        data.tag = '';
        if (data.archive && f.folder === 'archive') data.folder = '';
        close();
        await filter(data);
    });
    const columns = node('div', 'nl-fields');
    p.form.append(columns);
    const pick = (label, key, list, placeholder = 'Any') =>
        p.add(label, key, f[key], { '': placeholder, ...list }, columns);
    pick('Collection', 'collection', folderOptions());
    pick('Include subfolders', 'direct', { '1': 'Direct only' }, 'Include all');
    pick('Learning track', 'track', state.tracks);
    pick('Lesson', 'lesson', state.lessons);
    pick('Language', 'language', Object.fromEntries(state.languages.map((v) => [v, v.toUpperCase()])));
    pick('Favorite', 'favorite', { '1': 'Yes', '0': 'No' });
    pick('Pinned', 'pinned', { '1': 'Yes', '0': 'No' });
    pick(
        'Archive',
        'archive',
        { only: 'Archived', both: 'Both' },
        f.folder === 'archive' ? 'Archived' : 'Active',
    );
    pick('Date range', 'date', { created: 'Created' }, 'Last updated');
    p.add('From', 'from', f.from, 'date', columns);
    p.add('Through', 'to', f.to, 'date', columns);
    if (state.tags.length) {
        p.add('Match tags', 'match', f.match || 'any', { any: 'Any selected tag', all: 'All selected tags' });
        checks(
            p.form,
            'Tags',
            'tags',
            tagOptions(),
            f.tags || state.tags.filter((t) => t.name === f.tag).map((t) => t.id),
        );
    }
    p.footer.prepend(
        action('Clear all', () => {
            p.close();
            return filter({}, true);
        }),
    );
}
function folder(id, parent = null) {
    const current = state.folders.find((f) => f.id === id);
    const options = folderOptions();
    if (current)
        for (const item of state.folders) {
            let a = item;
            while (a) {
                if (a.id === id) {
                    delete options[item.id];
                    break;
                }
                a = state.folders.find((f) => f.id === a.parent_id);
            }
        }
    const p = popup(
        current ? 'Manage collection' : parent ? 'New subfolder' : 'New collection',
        current ? 'Save changes' : 'Create',
        async (data, close) => {
            const result = await post('collections', { ...data, id, action: 'save' });
            close();
            if (data.parent_id)
                await remember({ expanded: [...new Set([...state.prefs.expanded, +data.parent_id])] });
            await refresh();
        },
    );
    const name = p.add('Collection name', 'name', current?.name);
    name.required = true;
    name.maxLength = 80;
    name.focus();
    p.add('Parent folder', 'parent_id', current?.parent_id || parent, { '': 'Top level', ...options });
    p.add('Icon', 'icon', current?.icon || 'folder', {
        folder: 'Folder',
        database: 'Database',
        'code-slash': 'Code',
        layers: 'Layers',
        'file-text': 'Document',
        book: 'Book',
        'diagram-3': 'Diagram',
        server: 'Server',
        lock: 'Lock',
        lightning: 'Lightning',
        braces: 'Braces',
        terminal: 'Terminal',
    });
    p.add('Color', 'color', current?.color || '#6332c0', 'color');
    if (current) {
        p.option('Create subfolder', () => folder(null, id));
        const siblings = state.folders.filter((f) => f.parent_id === current.parent_id);
        const index = siblings.indexOf(current);
        for (const [text, delta] of [
            ['Move up', -1],
            ['Move down', 1],
        ])
            if (siblings[index + delta])
                p.option(text, async () => {
                    await post('collections', {
                        action: 'reorder',
                        id,
                        parent_id: current.parent_id,
                        before: siblings[index + (delta < 0 ? -1 : 2)]?.id,
                    });
                    p.close();
                    await refresh();
                });
        p.option(
            'Delete collection…',
            async () => {
                const impact = await api('library/collections/' + id + '/impact');
                const confirm = popup(
                    'Delete ' + current.name + '?',
                    'Confirm deletion',
                    async (data, close) => {
                        await post('collections', {
                            ...data,
                            id,
                            action: 'remove',
                            confirm: true,
                            delete_notes: data.mode === 'delete',
                        });
                        close();
                        reset();
                        await filter({}, true);
                    },
                );
                confirm.help(
                    impact.folders +
                        ' nested folders and ' +
                        impact.notes +
                        ' notes in this branch, including drafts and archived notes. Moving keeps the subfolder structure.',
                );
                const mode = confirm.add('Contents', 'mode', 'move', {
                    move: 'Move contents and keep notes',
                    delete: 'Delete all folders and notes in this branch',
                });
                const dest = confirm.add('Move to', 'parent_id', current.parent_id, {
                    '': 'Top level · notes become Unorganized',
                    ...options,
                });
                const typed = confirm.add('Type ' + current.name + ' to confirm', 'confirm_name');
                mode.onchange = () => {
                    typed.parentNode.hidden = mode.value !== 'delete';
                    dest.parentNode.hidden = !typed.parentNode.hidden;
                    typed.required = !typed.parentNode.hidden;
                };
                mode.onchange();
            },
            true,
        );
    } else {
        const select = p.add('Suggest from a learning track', 'suggest', '', {
            '': 'Choose a track',
            ...state.tracks,
        });
        select.onchange = () => {
            if (select.value) name.value = state.tracks[select.value];
        };
        p.help('Suggestions fill in the name. Your notes stay where they are.');
    }
}
function tags(id = null) {
    const current = state.tags.find((t) => t.id === id);
    const p = popup(
        current ? 'Edit tag' : 'Manage tags',
        current ? 'Save tag' : 'Create tag',
        async (data, close) => {
            await post('tags', { ...data, id, action: 'save' });
            close();
            await refresh();
            tags();
        },
    );
    const input = p.add('Tag name', 'name', current?.name);
    input.required = true;
    input.maxLength = 40;
    p.add('Color', 'color', current?.color || '#6243c8', 'color');
    if (!current)
        for (const t of state.tags) {
            const btn = action('#' + t.name + ' · ' + t.notes_count, () => tags(t.id), 'nl-option');
            btn.style.borderLeft = '5px solid ' + (t.color || '#6243c8');
            p.form.append(btn);
        }
    if (current && state.tags.length > 1)
        p.option('Merge into another tag…', () => {
            const choices = tagOptions();
            delete choices[id];
            const merge = popup('Merge #' + current.name, 'Merge tags', async (data, close) => {
                await post('tags', { action: 'merge', id, target: data.target });
                close();
                await filter({ tags: [data.target], tag: '' });
            });
            merge.help(
                'Reassign all matching notes and remove the original tag. Existing assignments are preserved.',
            );
            merge.add('Destination tag', 'target', Object.keys(choices)[0], choices);
        });
}
const cards = () => $$('[data-note-id]');
const isChecked = (id) => (all ? !excluded.has(id) : selected.has(id));
const size = () => (all ? state.count - excluded.size : selected.size);
function setCheck(id, on) {
    if (all) on ? excluded.delete(id) : excluded.add(id);
    else on ? selected.add(id) : selected.delete(id);
}
function paint() {
    root.classList.toggle('selecting', selecting);
    $('.nl-bulk').hidden = !selecting;
    $('[data-count]').textContent = size() + ' selected';
    $('[data-do=batch]').disabled = !size();
    $('[data-do=all]').textContent = 'Select all ' + state.count + ' matching';
    for (const card of cards()) $('[data-check]', card).checked = isChecked(+card.dataset.noteId);
    const page = $('[data-page]');
    page.checked = !!cards().length && cards().every((card) => isChecked(+card.dataset.noteId));
    page.indeterminate = !page.checked && cards().some((card) => isChecked(+card.dataset.noteId));
}
function selection(card) {
    if (card) return { ids: [+card.dataset.noteId], revision: +card.dataset.revision };
    return all
        ? { all: true, expected: size(), filters: state.filters, exclude: [...excluded] }
        : { ids: [...selected] };
}
async function change(card, action, patch = {}) {
    const res = await post('notes', { ...selection(card), action, ...patch });
    document.querySelector('.nl-dialog')?.close();
    reset();
    if (!res.affected) return;
    await refresh();
    if (!cards().length && new URL(location.href).searchParams.has('page')) await refresh(filterURL({}));
    notify(res.affected === 1 ? 'Note updated' : res.affected + ' notes updated');
}
async function download(card) {
    const res = await api('library/notes', { ...selection(card), action: 'export' }, true);
    const link = node('a');
    link.download = (card ? 'note' : 'notes') + '.zip';
    link.href = URL.createObjectURL(await res.blob());
    link.click();
    setTimeout(() => URL.revokeObjectURL(link.href), 30000);
    document.querySelector('.nl-dialog')?.close();
}
function menu(card) {
    const id = Number(card?.dataset.noteId),
        url = '/notes/' + id;
    const p = popup(card ? $('.nl-title', card).textContent : size() + ' notes selected');
    const toggle = (name) =>
        change(card, name, { value: $('[data-do=' + name + ']', card).ariaPressed !== 'true' });
    if (card) {
        const draft = card.dataset.draft === '1';
        p.link('Open', draft ? url + '/edit' : url);
        p.link('Edit', url + '/edit');
        p.option('Quick preview', async () => {
            const preview = popup($('.nl-title', card).textContent);
            preview.d.classList.add('wide');
            const frame = node('iframe');
            frame.title = 'Read-only preview';
            frame.src = url + '?preview=1';
            preview.form.append(frame);
        });
        p.option('Duplicate', async () => {
            const copy = await api(id + '/duplicate', {});
            location.assign('/notes/' + copy.id + '/edit');
        });
        p.option($('[data-do=pinned]', card).ariaLabel, () => toggle('pinned'));
        p.option($('[data-do=favorite]', card).ariaLabel, () => toggle('favorite'));
        if (state.prefs.sort === 'manual') {
            const siblings = cards().filter(
                (c) => c.dataset.folder === card.dataset.folder && c.parentNode === card.parentNode,
            );
            const index = siblings.indexOf(card);
            if (index > 0)
                p.option('Move up', () =>
                    change(card, 'reorder', { before: siblings[index - 1].dataset.noteId }),
                );
            if (index < siblings.length - 1)
                p.option('Move down', () =>
                    change(card, 'reorder', { before: siblings[index + 2]?.dataset.noteId }),
                );
        }
    } else {
        p.option('Pin', () => change(null, 'pinned', { value: true }));
        p.option('Unpin', () => change(null, 'pinned', { value: false }));
    }
    p.option('Move to collection', () => {
        const move = popup('Move to collection', 'Move', (data) => change(card, 'move', data));
        move.add('Destination', 'collection', card?.dataset.folder, {
            '': 'Unorganized',
            ...folderOptions(),
        });
    });
    for (const [key, title] of [
        ['add', 'Assign tags'],
        ['remove', 'Remove tags'],
    ])
        if (state.tags.length)
            p.option(title, () => {
                const tags = popup(title, 'Apply', (_, close, form) =>
                    change(card, key, { tags: new FormData(form).getAll('tags') }),
                );
                checks(tags.form, 'Tags', 'tags', tagOptions());
            });
    if (!state.tags.length) p.option('Create tag', () => tags());
    if (card?.dataset.draft !== '1' && state.filters.folder !== 'drafts') {
        if (!card || card.dataset.archive === '0')
            p.option('Archive', () => {
                const a = popup('Archive notes?', 'Archive', () => change(card, 'archive', { value: true }));
                a.help('You can restore these notes from Archived.');
            });
        if (!card || card.dataset.archive === '1')
            p.option('Restore from archive', () => change(card, 'archive', { value: false }));
    }
    p.option('Export ZIP', () => download(card));
    p.option(
        'Delete',
        () => {
            const d = popup(
                card ? 'Delete this note?' : 'Delete ' + size() + ' notes?',
                'Confirm deletion',
                () => change(card, 'delete', { confirm: true }),
            );
            d.help('This removes the selection from your library and linked lessons.');
        },
        true,
    );
}
async function preference(key, value) {
    const patch = { [key]: value };
    if (key === 'view' && value === 'grouped' && state.prefs.group === 'none') patch.group = 'collection';
    if (key === 'group' && value === 'none') patch.view = 'grid';
    await remember(patch);
    await filter(patch);
}
const mobile = matchMedia('(max-width: 1080px)');
const folderButton = document.querySelector('[data-notes-toggle]');
const railButton = document.querySelector('[data-collapse-rail]');

// A width change can leave the search row partly under the sticky header.
let libraryWidth = window.innerWidth;
window.addEventListener('resize', () => {
    if (libraryWidth === window.innerWidth) return;
    libraryWidth = window.innerWidth;
    const toolbar = $('.nl-tools').getBoundingClientRect();
    const header = document.querySelector('.bar').getBoundingClientRect();
    if (toolbar.top < header.bottom && toolbar.bottom > header.bottom)
        window.scrollTo({ top: 0, behavior: 'instant' });
});
function syncNavigation(open = false) {
    drawer = mobile.matches && open;
    root.classList.toggle('drawer', drawer);
    const visible = mobile.matches ? drawer : !root.classList.contains('folded');
    folderButton.setAttribute('aria-expanded', String(visible));
    folderButton.title = visible ? 'Hide notes folders' : 'Show notes folders';
    const panel = $('#nl-side');
    if (drawer) {
        panel.setAttribute('role', 'dialog');
        panel.setAttribute('aria-modal', 'true');
    } else {
        panel.removeAttribute('role');
        panel.removeAttribute('aria-modal');
    }
    for (const el of [
        document.querySelector('.bar'),
        document.querySelector('#navigation'),
        $('.nl-results'),
    ])
        el.inert = drawer;
}
async function toggleDrawer() {
    if (mobile.matches) {
        syncNavigation(!drawer);
        if (drawer) $('.nl-close').focus({ preventScroll: true });
        else folderButton.focus({ preventScroll: true });
    } else {
        const collapsed = root.classList.toggle('folded');
        syncNavigation();
        try {
            await remember({ collapsed });
        } catch (error) {
            if (root.classList.contains('folded') === collapsed) {
                root.classList.toggle('folded', !collapsed);
                state.prefs.collapsed = !collapsed;
                syncNavigation();
            }
            throw error;
        }
    }
}
folderButton.onclick = () => run(toggleDrawer);
mobile.addEventListener('change', () => {
    const wasInside = $('#nl-side').contains(document.activeElement);
    syncNavigation();
    if (wasInside) folderButton.focus({ preventScroll: true });
});
railButton.title = 'Toggle main navigation';
async function doAction(button) {
    const key = button.dataset.do,
        id = Number(button.dataset.id) || null,
        card = button.closest('.nl-card');
    switch (key) {
        case 'global':
            document.querySelector('[data-open-search]').click();
            break;
        case 'toggle':
            return toggleDrawer();
        case 'view':
            return preference('view', button.dataset.id);
        case 'filter':
            return filters();
        case 'tags':
            return tags();
        case 'folder':
            return folder(id);
        case 'expand': {
            const open = button.ariaExpanded !== 'true';
            button.ariaExpanded = String(open);
            button.parentNode.nextElementSibling.hidden = !open;
            const ids = new Set(state.prefs.expanded);
            open ? ids.add(id) : ids.delete(id);
            return remember({ expanded: [...ids] });
        }
        case 'select':
            selecting = true;
            paint();
            $('[data-page]').focus();
            break;
        case 'all':
            all = true;
            excluded.clear();
            paint();
            break;
        case 'cancel':
            reset();
            paint();
            break;
        case 'batch':
            return menu(null);
        case 'menu':
            return menu(card);
        case 'pinned':
        case 'favorite':
            return change(card, key, { value: button.ariaPressed !== 'true' });
        case 'direct':
            return filter({ direct: 1 });
        case 'clear':
            return filter(
                {
                    folder: state.filters.folder,
                    collection: state.filters.collection,
                    smart: state.filters.smart,
                },
                true,
            );
        case 'remove': {
            const field = button.dataset.id,
                old = state.filters[field];
            return filter({
                [field]: Array.isArray(old) ? old.filter((v) => String(v) !== button.dataset.val) : null,
            });
        }
    }
}
let sortables = [];
function enableFolderSorting() {
    for (const tree of $$('.nl-tree'))
        sortables.push(
            Sortable.create(tree, {
                group: 'folders',
                draggable: '.nl-branch',
                handle: '.nl-link',
                animation: 120,
                delay: 250,
                delayOnTouchOnly: true,
                onEnd(e) {
                    if (e.from === e.to && e.oldIndex === e.newIndex) return;
                    run(async () => {
                        try {
                            await post('collections', {
                                id: e.item.dataset.folderId,
                                action: 'reorder',
                                parent_id: e.to.dataset.parent || null,
                                before: e.item.nextElementSibling?.dataset.folderId,
                            });
                        } finally {
                            await refresh();
                        }
                    });
                },
            }),
        );
}
function mount() {
    for (const item of sortables) item.destroy();
    sortables = [];
    root = document.getElementById('catalog');
    state = JSON.parse(root.dataset.library);
    const wasOpen = drawer;
    syncNavigation();
    if (wasOpen) folderButton.focus({ preventScroll: true });
    document.querySelector('.bar .nl-new').href = root.dataset.create;
    const input = $('.nl-search input');
    input.oninput = () => {
        clearTimeout(timer);
        controller?.abort();
        timer = setTimeout(
            () =>
                run(() => refresh(filterURL({ q: input.value.trim(), sort: null }), 'replace', false, true)),
            260,
        );
    };
    input.onkeydown = (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            run(() => filter({ q: input.value.trim(), sort: null }));
        }
        if (e.key === 'Escape') {
            input.value = '';
            input.oninput();
        }
    };
    root.onkeydown = (e) => {
        if (e.key === 'Escape' && drawer) {
            e.preventDefault();
            toggleDrawer();
        }
        if (drawer && e.key === 'Tab') {
            const controls = $$('a[href],button,summary,input,select', $('#nl-side')).filter(
                (el) => el.getClientRects().length && !el.disabled,
            );
            const first = controls[0],
                last = controls.at(-1);
            if ((e.shiftKey && e.target === first) || (!e.shiftKey && e.target === last)) {
                e.preventDefault();
                (e.shiftKey ? last : first).focus();
            }
        }
        if (
            !['ArrowUp', 'ArrowDown'].includes(e.key) ||
            (!e.target.matches('.nl-title') && e.target !== input)
        )
            return;
        e.preventDefault();
        const items = [input, ...$$('.nl-title')];
        items[
            (items.indexOf(e.target) + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length
        ]?.focus();
    };
    root.onclick = (e) => {
        const b = e.target.closest('[data-do]');
        if (b) {
            e.preventDefault();
            run(() => doAction(b));
            return;
        }
        const link = e.target.closest('a[href]');
        if (link && link.pathname === '/notes' && !e.ctrlKey && !e.metaKey && !e.shiftKey) {
            e.preventDefault();
            run(async () => {
                await refresh(link.href, 'push', !!link.closest('.nl-pages'));
                window.scrollTo(0, 0);
            });
        }
    };
    root.onchange = (e) => {
        const t = e.target;
        if (t.dataset.setting) return run(() => preference(t.dataset.setting, t.value));
        if (t.hasAttribute('data-check')) {
            setCheck(+t.closest('.nl-card').dataset.noteId, t.checked);
            selecting = true;
            paint();
        }
        if (t.hasAttribute('data-page')) {
            cards().forEach((c) => setCheck(+c.dataset.noteId, t.checked));
            paint();
        }
    };
    const more = $('[data-more]');
    more.ontoggle = () => {
        if (more.open !== !!state.prefs.more) run(() => remember({ more: more.open }));
    };
    paint();
    enableFolderSorting();
}
window.onpopstate = () => run(() => refresh(location.href, 'pop', false));
mount();
