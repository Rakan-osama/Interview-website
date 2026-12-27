import { el, modal, button, request, download, choose, uid } from './ui';
import { render } from './render';

import DOMPurify from 'dompurify';
import { zipSync, unzipSync, strToU8, strFromU8 } from 'fflate';
function media(doc) {
    const files = new Map();
    function walk(n) {
        const d = n.attrs?.data;
        if (d?.file) files.set(d.file, d);
        n.content?.forEach(walk);
    }
    walk(doc);
    return files;
}
export function markdown(n) {
    const d = n.attrs?.data || {},
        kids = n.content || [],
        lines = kids.map(markdown),
        text = lines.join(''),
        blocks = lines.join('\n\n');
    switch (n.type) {
        case 'text': {
            let s = n.text;
            for (const m of n.marks || []) {
                const ch = { italic: '*', bold: '**', strike: '~~', code: '\x60' }[m.type];
                if (ch) s = ch + s + ch;
                if (m.type === 'link') s = '[' + s + '](' + m.attrs.href + ')';
            }
            return s;
        }
        case 'hardBreak':
            return '  \n';
        case 'paragraph':
            return text;
        case 'heading':
            return '#'.repeat(n.attrs.level) + ' ' + text;
        case 'horizontalRule':
            return '---';
        case 'table':
            return [
                lines[0],
                '| ' + kids[0].content.map(() => '---').join(' | ') + ' |',
                ...lines.slice(1),
            ].join('\n');
        case 'tableRow':
            return (
                '| ' + lines.map((v) => v.replaceAll('|', '\\|').replaceAll('\n', '<br>')).join(' | ') + ' |'
            );
        case 'bulletList':
        case 'orderedList':
        case 'taskList':
            return lines
                .map(
                    (s, i) =>
                        (n.type === 'taskList'
                            ? kids[i].attrs.checked
                                ? '- [x] '
                                : '- [ ] '
                            : n.type === 'orderedList'
                              ? i + 1 + '. '
                              : '- ') + s.replaceAll('\n', '\n    '),
                )
                .join('\n');
        case 'blockquote':
        case 'callout':
            return '> ' + [d.title || d.kind, blocks].filter(Boolean).join('\n').replaceAll('\n', '\n> ');
        case 'codePanel':
        case 'terminal':
        case 'mermaid':
        case 'jsonView': {
            const fence = '~'.repeat(
                Math.max(3, ...((d.source || '').match(/~+/g) || []).map((v) => v.length + 1)),
            );
            return (
                fence +
                (d.language || { terminal: 'bash', mermaid: 'mermaid', jsonView: 'json' }[n.type] || '') +
                '\n' +
                (d.source || '') +
                '\n' +
                fence
            );
        }
        case 'media':
            return '![' + (d.alt || d.name || '') + '](' + (d.url || d.name) + ')';
        case 'attachment':
            return '[' + d.name + '](' + d.name + ')';
        default:
            return [
                blocks,
                ...Object.entries(d).map(([k, v]) => (typeof v === 'object' ? JSON.stringify(v) : v)),
            ]
                .filter(Boolean)
                .join('\n\n');
    }
}
async function portable(data, id, includeFiles) {
    const { revision, draft_key, ...snapshot } = data;
    const stored = id ? await request(id + '/reviews') : {};
    const serialized = JSON.stringify(snapshot.content);
    const reviews = Object.fromEntries(Object.entries(stored).filter(([key]) => serialized.includes(key)));
    const item = { ...snapshot, reviews };
    if (!includeFiles) return download('note.json', JSON.stringify(item, null, 2), 'application/json');
    const bundle = { 'note.json': strToU8(JSON.stringify(item)) };
    for (const [key] of media(data.content)) {
        const res = await fetch('/notes/' + id + '/files/' + key);
        if (!res.ok) throw Error('Cannot export an unavailable attachment.');
        bundle['files/' + key] = new Uint8Array(await res.arrayBuffer());
    }
    download('note.zip', zipSync(bundle, { level: 1 }), 'application/zip');
}
async function restoreFile(file) {
    if (file.size > 150 * 1024 * 1024) throw Error('Backup is too large for this browser importer.');
    const raw = new Uint8Array(await file.arrayBuffer());
    let size = 0;
    const bundle = file.name.toLowerCase().endsWith('.zip')
        ? unzipSync(raw, {
              filter: (entry) => {
                  if (!/^(note\.json|files\/[a-f0-9-]{36})$/.test(entry.name)) return false;
                  size += entry.originalSize;
                  if (size > 150 * 1024 * 1024 || entry.originalSize > 10 * 1024 * 1024)
                      throw Error('Backup size limits exceeded.');
                  return true;
              },
          })
        : { 'note.json': raw };
    const data = JSON.parse(strFromU8(bundle['note.json']));
    if (data.version !== 1 || data.content?.type !== 'doc') throw Error('Unknown backup format.');
    const files = media(data.content);
    for (const key of files.keys())
        if (!bundle['files/' + key])
            throw Error('This JSON references uploads. Use the ZIP backup to restore them.');
    const copy = await request('draft', 'POST', {
        version: 1,
        revision: 0,
        draft_key: uid(),
        content: { type: 'doc', content: [{ type: 'paragraph', attrs: { id: uid() } }] },
    });
    for (const [key, d] of files) {
        const form = new FormData();
        form.append('file', new File([bundle['files/' + key]], d.name));
        const uploaded = await request(copy.id + '/files', 'POST', form);
        const visit = (n) => {
            if (n.attrs?.data?.file === key) n.attrs.data.file = uploaded.file;
            n.content?.forEach(visit);
        };
        visit(data.content);
    }
    await request(copy.id + '/document', 'PUT', {
        ...data,
        revision: copy.revision,
        manual: true,
        collection_id: null,
        archived: false,
        title: (data.title || 'Untitled').slice(0, 245) + ' (copy)',
    });
    for (const [key, state] of Object.entries(data.reviews || {}))
        if (/^[a-f0-9-]{36}$/i.test(key))
            await request(copy.id + '/reviews/' + key, 'PUT', {
                status: state.status,
                personal: state.personal,
            });
    if(data.study) await request('library/study/'+copy.id,'PUT',data.study);
    location.assign('/notes/' + copy.id + '/edit');
}
async function html(data, id) {
    const content = el('article');
    content.append(el('h1', '', data.title));
    const inner = el();
    content.append(inner);
    await render(inner, data.content, id);
    content.querySelectorAll('button,.code-lines,[role=status]').forEach((n) => n.remove());
    content.querySelectorAll('[hidden],details').forEach((n) => {
        n.hidden = false;
        n.open = true;
    });
    for (const img of content.querySelectorAll('img[src^="/notes/"]')) {
        const file = await (await fetch(img.src)).blob();
        img.src = await new Promise((resolve) => {
            const r = new FileReader();
            r.onload = () => resolve(r.result);
            r.readAsDataURL(file);
        });
    }
    const safe = DOMPurify.sanitize(content.outerHTML, {
        USE_PROFILES: { html: true },
        FORBID_TAGS: ['script', 'iframe', 'style', 'object', 'embed'],
    });
    download(
        'note.html',
        '<!doctype html><meta charset="utf-8"><meta http-equiv="Content-Security-Policy" content="default-src \'none\'; style-src \'unsafe-inline\'; img-src data: https:"><title>Note</title><style>body{font:17px/1.5 system-ui;max-width:960px;margin:auto;padding:24px}img{max-width:100%}table{border-collapse:collapse}td,th{padding:8px;border:1px solid #bbb}pre{white-space:pre-wrap;background:#efeff6;padding:14px}</style>' +
            safe,
        'text/html',
    );
}
export function actions(ctx) {
    const { store } = ctx,
        { id } = store,
        data = store.snapshot(),
        { body, box } = modal('Note actions');
    const run = async (fn) => {
        try {
            await fn();
        } catch (e) {
            alert(e.message);
        }
    };
    const add = (name, fn) => body.append(button(name, '', () => run(fn)));
    if (ctx.editor) {
        add('Import Markdown', () =>
            choose('.md,.markdown,.txt', async ([file]) =>
                run(async () => {
                    const doc = await request('import', 'POST', { source: await file.text() });
                    ctx.editor
                        .chain()
                        .focus()
                        .insertContentAt(ctx.editor.state.doc.content.size, doc.content)
                        .run();
                    box.close();
                }),
            ),
        );
        add('Restore JSON or ZIP as copy', () =>
            choose('.zip,.json', ([file]) => run(() => restoreFile(file))),
        );
    }
    add('Export Markdown', () => download('note.md', markdown(data.content), 'text/markdown'));
    add('Export HTML', () => html(data, id));
    add('Export JSON', () => portable(data, id, false));
    add('Backup with files (ZIP)', () => portable(data, id, true));
    if (id) {
        add('Version history', async () => {
            const versions = await request(id + '/history');
            const list = el();
            body.replaceChildren(list);
            for (const [i, v] of versions.entries()) {
                list.append(
                    button(
                        '#' +
                            v.revision +
                            (i === 0 ? ' · Latest' : '') +
                            ' · ' +
                            v.kind +
                            ' · ' +
                            v.created_at,
                        'clock',
                        () =>
                            run(async () => {
                                const snapshot = await request(id + '/history/' + v.revision);
                                const version = modal('Version ' + v.revision + ' · ' + snapshot.title, true);
                                if (i > 0)
                                    version.top.append(
                                        button(
                                            'Restore as new revision',
                                            'arrow-counterclockwise',
                                            () =>
                                                run(async () => {
                                                    if (
                                                        !confirm(
                                                            'Restore this version? Save any unsaved edits first.',
                                                        )
                                                    )
                                                        return;
                                                    await request(id + '/document', 'PUT', {
                                                        ...snapshot,
                                                        manual: true,
                                                        revision: ctx.revision ?? data.revision,
                                                    });
                                                    location.reload();
                                                }),
                                            true,
                                        ),
                                    );
                                await render(version.body, snapshot.content, id);
                            }),
                        true,
                    ),
                );
            }
        });
        const versions = request(id + '/history');
        versions.then((rows) => {
            if (rows.some((v) => v.kind === 'migration'))
                add('Download original source', () => location.assign('/notes/' + id + '/original'));
        });
    }
    body.append(
        el(
            'p',
            'small mt-3',
            'Markdown flattens custom blocks and table styling. JSON keeps editable structure and file references. ZIP includes uploaded files and review progress.',
        ),
    );
}
