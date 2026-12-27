import { Editor } from '@tiptap/core';
import { TextSelection, NodeSelection } from '@tiptap/pm/state';
import { extensions } from './extensions';
import {
    button,
    el,
    modal,
    field,
    atoms,
    tones,
    names,
    uid,
    fullscreen,
    request,
    choose,
    download,
} from './ui';
import { saving } from './save';
import { picker, tableSettings } from './table';
import { settings } from './widgets';
import { insertMenu, tools } from './menus';
const root = document.querySelector('[data-note-root]');
if (root) {
    const initial = JSON.parse(root.dataset.initial);
    const start = () => init(root, initial);
    if (initial.compact && !location.hash.includes('notes')) {
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                observer.disconnect();
                start();
            }
        });
        observer.observe(root);
    } else start();
}
function init(root, initial) {
    const $ = (s) => root.querySelector(s),
        form = root.closest('form'),
        page = $('.nw-page'),
        side = $('.nw-inspector'),
        handle = $('.nw-block'),
        bubble = $('.nw-bubble');
    let shown = '',
        closed = '',
        active = 0,
        drag = null;
    const ctx = { initial, root, inspect, setData, action, upload, open, blockAt };
    const editor = new Editor({
        element: page,
        extensions: extensions(ctx),
        content: initial.content || { type: 'doc', content: [{ type: 'paragraph', attrs: { id: uid() } }] },
        enableContentCheck: true,
        onContentError: ({ error }) => {
            throw error;
        },
        editorProps: {
            attributes: {
                'aria-label': 'Note content',
                role: 'textbox',
                'aria-multiline': 'true',
                dir: 'auto',
            },
            handlePaste: (_, ev) => {
                if (ev.clipboardData.files.length) {
                    upload([...ev.clipboardData.files]);
                    return true;
                }
                const text = ev.clipboardData.getData('text/plain');
                if (
                    editor.isActive('table') &&
                    text.includes('\t') &&
                    !ev.clipboardData.getData('text/html')
                ) {
                    const rows = text
                        .trimEnd()
                        .split(/\r?\n/)
                        .map((s) => s.split('\t'));
                    const table = el('table');
                    for (const row of rows) {
                        const tr = table.insertRow();
                        for (const value of row) tr.insertCell().textContent = value;
                    }
                    editor.view.pasteHTML(table.outerHTML);
                    return true;
                }
                return false;
            },
            handleDrop: (_, ev) => {
                if (ev.dataTransfer.files.length) {
                    upload([...ev.dataTransfer.files]);
                    return true;
                }
                return false;
            },
        },
    });
    ctx.editor = editor;
    ctx.store = saving(root, editor, initial);
    const store = ctx.store;
    function blockAt(pos) {
        return { pos, node: editor.state.doc.nodeAt(pos) };
    }
    function current() {
        const s = editor.state.selection,
            $p = s.$from;
        if (s instanceof NodeSelection) return blockAt(s.from);
        for (let i = $p.depth; i >= 1; i--)
            if (['table', 'callout', 'toggle', 'columns'].includes($p.node(i).type.name))
                return blockAt($p.before(i));
        return blockAt($p.depth ? $p.before(1) : 0);
    }
    function setData(pos, patch) {
        const node = editor.state.doc.nodeAt(pos);
        if (!node) return;
        editor.view.dispatch(
            editor.state.tr.setNodeMarkup(pos, undefined, {
                ...node.attrs,
                data: { ...node.attrs.data, ...patch },
            }),
        );
    }
    const layout = $('.nw-layout');
    const canDock = () => layout.clientWidth >= 1000;
    function closeInspector() {
        closed = shown;
        side.hidden = true;
    }
    function updateLayout() {
        const narrow = !canDock();
        if (narrow && !layout.hasAttribute('data-drawer')) closeInspector();
        layout.toggleAttribute('data-drawer', narrow);
        // A lesson can have two navigation rails even on a wide screen.
        // Use the free margin for settings when it is wide enough.
        const rect = layout.getBoundingClientRect();
        const right = document.documentElement.clientWidth - rect.right;
        const left = rect.left;
        const gutter = right >= 252 ? right : left;
        const outside = narrow && initial.compact && gutter >= 252 && rect.width > 0;
        side.classList.toggle('nw-in-margin', outside);
        side.style.removeProperty('width');
        side.style.removeProperty('left');
        if (outside) {
            side.style.width = Math.min(320, Math.floor(gutter) - 20) + 'px';
            if (right < 252) side.style.left = Math.round(left) - parseInt(side.style.width) - 10 + 'px';
        }
        if (layout.clientWidth) {
            const s = editor.state.selection;
            position(s.$from.depth ? s.$from.before(1) : s.from);
        }
    }
    new ResizeObserver(updateLayout).observe(layout);
    window.addEventListener('resize', updateLayout);
    document.addEventListener('pointerdown', (event) => {
        if (!side.hidden && !canDock() && !side.contains(event.target)) closeInspector();
    });
    document.addEventListener('keydown', (event) => {
        if (
            event.key !== 'Escape' ||
            document.querySelector('dialog[open]') ||
            document.fullscreenElement ||
            root.querySelector('.nw-pop')
        )
            return;
        if (!side.hidden && !canDock()) closeInspector();
        else if (root.classList.contains('nw-full')) ctx.toggleFullscreen();
        else if (!side.hidden) closeInspector();
    });
    function inspect(force = false) {
        const block = current();
        if (!block?.node) return;
        const { node, pos } = block,
            type = node.type.name,
            id = node.attrs.id;
        if (!force && shown === id && type !== 'table') return;
        if (!force && closed === id) return;
        shown = id;
        closed = '';
        side.replaceChildren();
        const head = el('div', 'nw-sidehead');
        head.append(el('strong', '', 'Block settings'), button('Close settings', 'x-lg', closeInspector));
        side.append(head, el('div', 'nw-sub', names[type] || type.charAt(0).toUpperCase() + type.slice(1)));
        side.hidden = !force && (!canDock() || !['table', 'toggle', 'callout', ...atoms].includes(type));
        if (side.hidden) return;
        if (type === 'table') tableSettings(side, ctx, block);
        else if (['toggle', 'callout', ...atoms].includes(type)) settings(side, ctx, block);
        const actions = el('div', 'nw-group');
        actions.append(el('strong', '', 'Block actions'));
        for (const [title, icon] of [
            ['Move up', 'arrow-up'],
            ['Move down', 'arrow-down'],
            ['Duplicate', 'copy'],
            ['Copy block', 'clipboard'],
            ...(ctx.copy ? [['Paste block', 'clipboard-plus']] : []),
            ['Insert before', 'plus'],
            ['Insert after', 'plus'],
            ['Delete block', 'trash'],
        ])
            actions.append(button(title, icon, () => action(title, pos), true));
        side.append(actions);
    }
    function action(title, pos, target = null) {
        const { doc, tr } = editor.state,
            node = doc.nodeAt(pos);
        if (!node) return;
        const end = pos + node.nodeSize;
        if (title === 'Copy block') {
            ctx.copy = node.toJSON();
            inspect(true);
            const html = editor.view.serializeForClipboard(doc.slice(pos, end));
            navigator.clipboard.write([
                new ClipboardItem({
                    'text/plain': new Blob([node.attrs.data?.source || node.textContent || html.text], {
                        type: 'text/plain',
                    }),
                    'text/html': new Blob([html.dom.innerHTML], { type: 'text/html' }),
                }),
            ]);
            return;
        }
        if (title.startsWith('Insert')) {
            const at = title.endsWith('before') ? pos : end;
            editor
                .chain()
                .insertContentAt(at, { type: 'paragraph' })
                .setTextSelection(at + 1)
                .focus()
                .run();
            open('insert', handle.firstChild);
            return;
        }
        if (title === 'Delete block') {
            editor.chain().focus().deleteRange({ from: pos, to: end }).run();
            side.hidden = true;
            return;
        }
        if (title === 'Duplicate' || title === 'Paste block') {
            const copy = structuredClone(title === 'Duplicate' ? node.toJSON() : ctx.copy);
            const renew = (n) => {
                if (n.attrs?.id) n.attrs.id = uid();
                n.content?.forEach(renew);
            };
            renew(copy);
            editor.chain().focus().insertContentAt(end, copy).run();
            return;
        }
        const dest =
            target ??
            (title === 'Move up'
                ? pos - (doc.resolve(pos).nodeBefore?.nodeSize || 0)
                : end + (doc.resolve(end).nodeAfter?.nodeSize || 0));
        if (dest >= pos && dest <= end) return;
        const at = dest > end ? dest - node.nodeSize : dest;
        tr.delete(pos, end).insert(at, node);
        tr.setSelection(NodeSelection.create(tr.doc, at));
        editor.view.dispatch(tr.scrollIntoView());
        editor.view.focus();
    }
    function position(pos) {
        if (drag !== null) return;
        const dom = editor.view.nodeDOM(pos);
        if (!dom?.getBoundingClientRect) return;
        active = pos;
        handle.style.top =
            dom.getBoundingClientRect().top - $('.nw-canvas').getBoundingClientRect().top + 'px';
    }
    const add = button('Insert beside block', 'plus-lg', () => {
        const n = blockAt(active).node;
        if (n.type.name === 'paragraph' && !n.content.size) {
            editor.commands.setTextSelection(active + 1);
            open('insert', add);
        } else action('Insert after', active);
    });
    const grab = button('Block settings and actions', 'grip-vertical', () => {
        if (blockAt(active).node.type.name === 'table') {
            if (!editor.isActive('table')) editor.commands.setTextSelection(active + 4);
        } else editor.commands.setNodeSelection(active);
        inspect(true);
    });
    grab.draggable = true;
    grab.ondragstart = (e) => {
        drag = active;
        e.dataTransfer.setData('text/plain', '');
        e.dataTransfer.effectAllowed = 'move';
    };
    grab.ondragend = () => {
        drag = null;
    };
    handle.append(add, grab);
    function topAt(y) {
        let offset = 0;
        for (const dom of page.firstChild.children) {
            const box = dom.getBoundingClientRect();
            if (y < box.top + box.height / 2) return offset;
            offset += editor.state.doc.nodeAt(offset)?.nodeSize || 0;
        }
        return offset;
    }
    page.addEventListener(
        'dragover',
        (e) => {
            if (drag !== null) e.preventDefault();
        },
        true,
    );
    page.addEventListener(
        'drop',
        (e) => {
            if (drag === null) return;
            e.stopPropagation();
            e.preventDefault();
            const from = drag;
            drag = null;
            action('move', from, topAt(e.clientY));
        },
        true,
    );
    page.addEventListener('mousemove', (e) => {
        let n = e.target;
        while (n && n.parentNode !== editor.view.dom) n = n.parentNode;
        if (!n) return;
        let offset = 0;
        for (const item of editor.view.dom.children) {
            if (item === n) break;
            offset += editor.state.doc.nodeAt(offset)?.nodeSize || 0;
        }
        position(offset);
    });
    function open(mode, anchor, query = '') {
        insertMenu(ctx, mode, anchor, query);
    }
    async function upload(files, asFile = false) {
        try {
            if (!store.id && !(await store.save(false))) return;
            for (const f of files) {
                const body = new FormData();
                body.append('file', f);
                const data = await request(store.id + '/files', 'POST', body);
                editor
                    .chain()
                    .focus()
                    .insertContent({
                        type: data.image && !asFile ? 'media' : 'attachment',
                        attrs: { data: { file: data.file, name: data.name } },
                    })
                    .run();
            }
        } catch (e) {
            alert(e.message);
        }
    }
    ctx.toggleFullscreen = () => {
        const full = root.classList.toggle('nw-full');
        const toggle = root.querySelector('[data-editor-full]');
        toggle.title = toggle.ariaLabel = full ? 'Exit fullscreen' : 'Fullscreen';
        toggle.setAttribute('aria-pressed', String(full));
        toggle.firstChild.className = full ? 'bi bi-fullscreen-exit' : 'bi bi-arrows-fullscreen';
        if (full) root.scrollTop = 0;
        updateLayout();
        if (full) inspect();
    };
    tools(ctx, $('.nw-tools'), bubble);
    editor.on('selectionUpdate', () => {
        const s = editor.state.selection;
        const pos = s.$from.depth ? s.$from.before(1) : s.from;
        position(pos);
        inspect();
        bubble.hidden = !(s instanceof TextSelection && !s.empty);
        if (!bubble.hidden) {
            const r = editor.view.coordsAtPos(s.from);
            bubble.style.left = Math.max(4, Math.min(r.left, innerWidth - bubble.offsetWidth - 6)) + 'px';
            bubble.style.top = Math.max(5, r.top - 54) + 'px';
        }
    });
    editor.on('update', () => {
        const p = editor.state.selection.$from;
        const m =
            p.parent.isTextblock && p.parent.textBetween(0, p.parentOffset).match(/(?:^|\s)\/([\w-]*)$/);
        if (m && editor.isFocused) open('slash', null, m[1]);
        else root.querySelector('.nw-pop.slash')?.remove();
    });
    page.addEventListener('contextmenu', (e) => {
        if (!e.target.closest('td,th')) return;
        e.preventDefault();
        const hit = editor.view.posAtCoords({ left: e.clientX, top: e.clientY });
        if (hit && !editor.state.selection.constructor.name.includes('Cell'))
            editor.commands.setTextSelection(hit.pos);
        inspect(true);
        side.scrollTop = 0;
    });
    form.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            store.save();
        }
        if (e.altKey && e.shiftKey && ['ArrowUp', 'ArrowDown'].includes(e.key)) {
            e.preventDefault();
            const { $from, from } = editor.state.selection;
            action(e.key === 'ArrowUp' ? 'Move up' : 'Move down', $from.depth ? $from.before(1) : from);
        }
        if (e.key === 'Enter' && e.target.matches('input')) e.preventDefault();
    });
    $('[data-meta]').onclick = () => ($('.nw-meta').hidden = !$('.nw-meta').hidden);
    const tags = form.elements.tags;
    const chips = () => {
        const prefix=tags.value.slice(0,tags.value.lastIndexOf(',')+1);
        const used=prefix.split(',').map(v=>v.trim().toLowerCase());
        $('#note-tag-suggestions').replaceChildren(...JSON.parse(tags.dataset.tags).filter(t=>!used.includes(t)).map(t=>new Option(t,prefix+t)));
        const list = $('.chips');
        list.replaceChildren();
        for (const tag of tags.value
            .split(',')
            .map((t) => t.trim())
            .filter(Boolean)) {
            const b = button('Remove ' + tag, '', () => {
                tags.value = tags.value
                    .split(',')
                    .filter((t) => t.trim() !== tag)
                    .join(',');
                tags.dispatchEvent(new Event('input', { bubbles: true }));
            });
            b.textContent = /^(php|oop|api|sql|html|css|json|http|js)$/i.test(tag) ? tag.toUpperCase() : tag;
            list.append(b);
        }
        list.append(
            button('Add tag', 'plus', () => {
                $('.nw-meta').hidden = false;
                tags.focus();
            }),
        );
    };
    tags.oninput = chips;
    chips();
    if (!initial.compact) {
        const { lesson_id: l, track_id: t } = form.elements;
        l.onchange = () => {
            if (l.value) t.value = l.selectedOptions[0].dataset.track;
        };
        t.onchange = () => {
            if (l.selectedOptions[0].dataset.track !== t.value) l.value = '';
            for (const o of l.options) o.hidden = !!(t.value && o.value && o.dataset.track !== t.value);
        };
    } else
        form.querySelector('[data-expand-note]').onclick = async (e) => {
            if (!store.id && !store.hasChanges) return;
            e.preventDefault();
            if (await store.save(false)) location.assign('/notes/' + store.id + '/edit');
        };
    $('[data-preview]').onclick = async () => {
        const { body } = modal('Preview', true);
        (await import('./render')).render(body, store.snapshot().content, store.id);
    };
    position(0);
    root.dataset.ready = 'true';
}
