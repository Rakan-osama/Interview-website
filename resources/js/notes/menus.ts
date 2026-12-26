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
import { picker } from './table';
export function tools(ctx, bar, bubble) {
    const { editor: e, root } = ctx;
    const run =
        (name, ...args) =>
        () =>
            e
                .chain()
                .focus()
                [name](...args)
                .run();
    function add(parent, title, icon, fn, label = false) {
        const b = button(title, icon, fn, label);
        b.onmousedown = (ev) => ev.preventDefault();
        parent.append(b);
        return b;
    }
    const select = el('select');
    select.ariaLabel = 'Block type';
    ['Text', 'Heading 1', 'Heading 2', 'Heading 3', 'Heading 4'].forEach((v, i) =>
        select.append(new Option(v, i)),
    );
    select.onchange = () =>
        select.value === '0' ? run('setParagraph')() : run('setHeading', { level: +select.value })();
    bar.append(select);
    const link = () => {
        const value = prompt('HTTPS link or /notes/ID', e.getAttributes('link').href || 'https://');
        if (value === null) return;
        if (!value) e.chain().focus().extendMarkRange('link').unsetLink().run();
        else if (/^(https?:\/\/|mailto:|\/notes\/\d+$)/i.test(value))
            e.chain().focus().extendMarkRange('link').setLink({ href: value }).run();
        else alert('Use an HTTP, HTTPS, email or internal note link.');
    };
    ctx.root.addEventListener('keydown', (ev) => {
        if ((ev.ctrlKey || ev.metaKey) && ev.key === 'k') {
            ev.preventDefault();
            link();
        }
    });
    for (const p of [bar, bubble]) {
        for (const [title, icon] of [
            ['Bold', 'type-bold'],
            ['Italic', 'type-italic'],
            ['Underline', 'type-underline'],
            ['Strike', 'type-strikethrough'],
            ['Code', 'code'],
        ]) {
            const b = add(p, title, icon, run('toggle' + title));
            e.on('transaction', () => b.classList.toggle('lit', e.isActive(title.toLowerCase())));
        }
        for (const [title, icon] of [
            ['Highlight', 'highlighter'],
            ['Text color', 'type'],
        ]) {
            const b = add(p, title, icon, () => {
                const { box, body } = modal(title);
                const set = (color) => {
                    title === 'Highlight' ? run('setHighlight', { color })() : run('setColor', color)();
                    box.close();
                };
                for (const color of title === 'Highlight'
                    ? ['#fef08a', '#ccfbf1', '#fde3ec', '#dbeafe', '#e9d5ff']
                    : ['#0e7490', '#be123c', '#5b21b6', '#047857', '#1d4ed8']) {
                    const sw = button(color, '', () => set(color));
                    sw.style.background = color;
                    sw.textContent = '';
                    body.append(sw);
                }
                body.append(
                    field('Custom color', '#6434ed', set, 'color'),
                    button('Clear', '', () => {
                        run(title === 'Highlight' ? 'unsetHighlight' : 'unsetColor')();
                        box.close();
                    }),
                );
            });
        }
        add(p, 'Link', 'link-45deg', link);
    }
    e.on('selectionUpdate', () => (select.value = e.getAttributes('heading').level || 0));
    add(bar, 'Formatting', 'three-dots', (ev) => ctx.open('format', ev.currentTarget));
    add(bar, 'Undo', 'arrow-counterclockwise', run('undo'));
    add(bar, 'Redo', 'arrow-clockwise', run('redo'));
    add(bar, 'Fullscreen', 'arrows-fullscreen', ctx.toggleFullscreen).dataset.editorFull = '';
    add(bar, 'Note actions', 'file-earmark-arrow-down', async () => {
        (await import('./portability')).actions(ctx);
    });
    add(bar, 'Insert', 'plus-lg', (ev) => ctx.open('insert', ev.currentTarget), true).className = 'nw-insert';
}
export function insertMenu(ctx, mode, anchor, query) {
    const { editor: e, root } = ctx,
        slash = mode === 'slash';
    root.querySelector('.nw-pop')?.remove();
    const pop = el('div', 'nw-pop ' + mode);
    root.append(pop);
    const coords = anchor?.getBoundingClientRect() || e.view.coordsAtPos(e.state.selection.from);
    pop.style.left = Math.max(6, Math.min(coords.left, innerWidth - 290)) + 'px';
    if (coords.bottom > innerHeight * 0.6)
        pop.style.bottom = Math.max(0, innerHeight - coords.top + 4) + 'px';
    else pop.style.top = Math.max(5, coords.bottom + 5) + 'px';
    const list = el(),
        input = el('input');
    input.placeholder = 'Search blocks';
    input.ariaLabel = input.placeholder;
    let index = 0;
    const insert =
        (type, data = {}, content = undefined) =>
        () =>
            e.chain().focus().insertContent({ type, attrs: { data }, content }).run();
    const menu = [],
        item = (...a) => menu.push(a);
    const run =
        (cmd, ...args) =>
        () =>
            e
                .chain()
                .focus()
                [cmd](...args)
                .run();
    const fmt = 'Formatting';
    if (mode === 'format') {
        for (const v of ['left', 'center', 'right', 'justify'])
            item(fmt, 'Align ' + v, 'text-' + v, run('setTextAlign', v));
        for (const v of ['12px', '14px', '16px', '18px', '22px', '28px'])
            item(fmt, 'Size ' + v, 'fonts', run('setFontSize', v));
        for (const n of [-1, 1])
            item(
                fmt,
                n === 1 ? 'Indent' : 'Outdent',
                n === 1 ? 'text-indent-left' : 'text-indent-right',
                () => {
                    for (const t of ['taskItem', 'listItem'])
                        if (e.isActive(t)) return run(n > 0 ? 'sinkListItem' : 'liftListItem', t)();
                    const type = e.isActive('heading') ? 'heading' : 'paragraph';
                    run('updateAttributes', type, {
                        indent: Math.min(8, Math.max(0, (e.getAttributes(type).indent || 0) + n)),
                    })();
                },
            );
        item(fmt, 'Clear formatting', 'eraser', () => e.chain().focus().unsetAllMarks().clearNodes().run());
    } else {
        const basic = 'Basic Content',
            dev = 'Developer Tools',
            learn = 'Learning Tools';
        item(basic, 'Text', 'fonts', run('setParagraph'));
        for (let level = 1; level <= 4; level++)
            item(basic, 'Heading ' + level, 'type-h' + level, run('setHeading', { level }));
        item(basic, 'Table', 'table', () => {
            const box = picker(e);
            pop.replaceChildren(box);
            box.addEventListener('click', (ev) => {
                if (ev.target.closest('button')) pop.remove();
            });
            return 'stay';
        });
        for (const [title, cmd, icon] of [
            ['Bullet list', 'toggleBulletList', 'list-ul'],
            ['Numbered list', 'toggleOrderedList', 'list-ol'],
            ['Checklist', 'toggleTaskList', 'check2-square'],
            ['Blockquote', 'toggleBlockquote', 'quote'],
            ['Divider', 'setHorizontalRule', 'hr'],
        ])
            item(basic, title, icon, run(cmd));
        const p = { type: 'paragraph' };
        item(basic, 'Toggle', 'caret-right', insert('toggle', { title: 'Details' }, [p]));
        item(
            basic,
            'Columns',
            'layout-split',
            insert(
                'columns',
                {},
                [1, 2].map(() => ({ type: 'column', content: [p] })),
            ),
        );
        item(basic, 'External link', 'link-45deg', () => {
            const url = prompt('Link URL', 'https://');
            if (url && /^(https?:\/\/|mailto:)/i.test(url))
                e.chain()
                    .focus()
                    .insertContent({
                        type: 'text',
                        text: prompt('Display text', url) || url,
                        marks: [{ type: 'link', attrs: { href: url } }],
                    })
                    .run();
        });
        item(basic, 'Internal note link', 'journal', async () => {
            const { body, box } = modal('Link a note');
            const search = el('input');
            search.placeholder = 'Find notes';
            const results = el();
            body.append(search, results);
            const update = async () => {
                const arr = await request('lookup?q=' + encodeURIComponent(search.value));
                results.replaceChildren(
                    ...arr.map((n) =>
                        button(
                            n.title,
                            'journal',
                            () => {
                                box.close();
                                e.chain()
                                    .focus()
                                    .insertContent({
                                        type: 'text',
                                        text: n.title,
                                        marks: [{ type: 'link', attrs: { href: '/notes/' + n.id } }],
                                    })
                                    .run();
                            },
                            true,
                        ),
                    ),
                );
            };
            search.oninput = update;
            update();
            search.focus();
        });
        item(fmt, 'Callout', 'info-circle', insert('callout', { kind: 'Key Idea' }, [p]));
        for (const [kind, [icon]] of Object.entries(tones))
            item(
                fmt,
                kind === 'Interview Question' ? 'Interview callout' : kind,
                icon,
                insert('callout', { kind }, [p]),
            );
        for (const [type, icon] of [
            ['codePanel', 'code-slash'],
            ['api', 'globe'],
            ['jsonView', 'braces'],
            ['terminal', 'terminal'],
            ['comparison', 'layout-split'],
        ])
            item(
                dev,
                names[type],
                icon,
                insert(
                    type,
                    type === 'codePanel'
                        ? { language: 'php', source: '' }
                        : type === 'api'
                          ? { method: 'GET' }
                          : {},
                ),
            );
        for (const kind of [
            'Flowchart',
            'Sequence diagram',
            'ERD',
            'Class diagram',
            'State diagram',
            'Architecture',
        ])
            item('Diagrams', kind, 'diagram-3', insert('diagram', { kind, graph: { nodes: [], edges: [] } }));
        item('Diagrams', 'Mermaid', 'diagram-2', insert('mermaid', { source: '' }));
        for (const type of ['question', 'flashcard', 'hiddenAnswer'])
            item(
                learn,
                names[type],
                'card-text',
                insert(type, type === 'question' ? { difficulty: 'Junior' } : {}),
            );
        item('Media', 'Image', 'image', () =>
            choose('image/png,image/jpeg,image/gif,image/webp', ctx.upload, true),
        );
        item('Media', 'Image URL', 'link', () => {
            const url = prompt('HTTPS image URL');
            if (url?.startsWith('https://')) insert('media', { url })();
        });
        item('Media', 'File attachment', 'paperclip', () => choose('', (f) => ctx.upload(f, true), true));
    }
    function filter(s) {
        list.replaceChildren();
        index = 0;
        let last = '';
        for (const [group, title, icon, fn] of menu) {
            if (!title.toLowerCase().replaceAll(' ', '').includes(s.toLowerCase().replaceAll(' ', '')))
                continue;
            if (group !== last) {
                list.append(el('small', '', group));
                last = group;
            }
            const b = button(
                title,
                icon,
                () => {
                    if (slash) {
                        const pos = e.state.selection.from;
                        e.commands.deleteRange({ from: pos - query.length - 1, to: pos });
                        if (!pop.isConnected) root.append(pop);
                    }
                    if (fn() !== 'stay') pop.remove();
                },
                true,
            );
            b.onmousedown = (ev) => ev.preventDefault();
            list.append(b);
        }
        list.querySelector('button')?.classList.add('lit');
    }
    if (!slash) {
        pop.append(input);
        input.oninput = () => filter(input.value);
        input.focus();
    }
    pop.append(list);
    filter(query);
    const ac = new AbortController();
    document.addEventListener(
        'keydown',
        (ev) => {
            if (!pop.isConnected) {
                ac.abort();
                return;
            }
            if (ev.key === 'Escape') {
                pop.remove();
                e.commands.focus();
                return;
            }
            const buttons = list.querySelectorAll('button');
            if (!buttons.length || !list.isConnected) return;
            if (['ArrowDown', 'ArrowUp', 'Enter'].includes(ev.key)) {
                ev.preventDefault();
                ev.stopPropagation();
                if (ev.key === 'Enter') buttons[index].click();
                else {
                    buttons[index].classList.remove('lit');
                    index = (index + (ev.key === 'ArrowDown' ? 1 : -1) + buttons.length) % buttons.length;
                    buttons[index].classList.add('lit');
                    buttons[index].scrollIntoView({ block: 'nearest' });
                }
            }
        },
        { capture: true, signal: ac.signal },
    );
    document.addEventListener(
        'pointerdown',
        (ev) => {
            if (!pop.contains(ev.target)) {
                pop.remove();
                ac.abort();
            }
        },
        { signal: ac.signal },
    );
}
