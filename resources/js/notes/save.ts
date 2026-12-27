import { el, button, request, uid, download } from './ui';
function local(key, value = undefined) {
    return new Promise((resolve, reject) => {
        const open = indexedDB.open('backend-lab-notes', 1);
        open.onupgradeneeded = () => open.result.createObjectStore('drafts');
        open.onerror = () => reject(open.error);
        open.onsuccess = () => {
            const db = open.result,
                tx = db.transaction('drafts', 'readwrite'),
                s = tx.objectStore('drafts');
            const q = value === undefined ? s.get(key) : value === null ? s.delete(key) : s.put(value, key);
            tx.oncomplete = () => {
                resolve(q.result);
                db.close();
            };
            tx.onerror = () => reject(tx.error);
        };
    });
}
export function saving(root, editor, initial) {
    const form = root.closest('form'),
        inputs = form.elements,
        status = root.querySelector('.nw-status'),
        error = root.querySelector('.nw-error');
    let tab = uid();
    try {
        tab = sessionStorage.getItem('notesWindow') || tab;
        sessionStorage.setItem('notesWindow', tab);
    } catch {
        tab = 'session';
    }
    const base = 'notes:' + initial.owner + ':' + tab + ':';
    let key = base + (initial.id || location.pathname);
    const draft_key = uid();
    let dirty = false,
        timer,
        revision = initial.revision,
        id = initial.id,
        locked = false,
        inFlight = null,
        generation = 0,
        suppress = false;
    function snapshot() {
        const data = {
            content: editor.getJSON(),
            revision,
            draft_key,
            version: 1,
            archived: !!initial.archived,
            lesson_ids: inputs.lesson_ids ? Array.from(inputs.lesson_ids.selectedOptions, o=>Number(o.value)) : (initial.lesson_ids || []),
            title: inputs.title.value,
            tags: inputs.tags.value
                .split(',')
                .map((x) => x.trim())
                .filter(Boolean),
        };
        for (const k of ['track_id', 'book_id', 'lesson_id', 'collection_id'])
            data[k] = inputs[k] ? Number(inputs[k].value) || null : initial[k];
        for (const k of ['favorite', 'pinned']) data[k] = inputs[k].checked;
        return data;
    }
    function restore(data) {
        suppress = true;
        for (const k of ['title', 'tags', 'track_id', 'book_id', 'lesson_id', 'collection_id'])
            if (inputs[k]) inputs[k].value = k === 'tags' ? data.tags.join(', ') : (data[k] ?? '');
        for (const k of ['favorite', 'pinned']) inputs[k].checked = !!data[k];
        if(inputs.lesson_ids && data.lesson_ids) for(const option of inputs.lesson_ids.options) option.selected=data.lesson_ids.includes(+option.value);
        editor.commands.setContent(data.content, { errorOnInvalidContent: true });
        suppress = false;
        inputs.tags.dispatchEvent(new Event('input', { bubbles: true }));
    }
    function stash() {
        local(key, { id, data: snapshot() }).catch(() => {
            status.title = 'Local recovery unavailable';
        });
    }
    function changed() {
        if (suppress) return;
        dirty = true;
        generation++;
        status.dataset.state = 'busy';
        status.textContent = 'Unsaved';
        clearTimeout(timer);
        stash();
        if (!locked) timer = setTimeout(() => save(false), 1500);
    }
    function conflict(message, remote) {
        locked = true;
        error.hidden = false;
        error.replaceChildren(
            el('span', '', message + ' '),
            button('Open latest', '', () => window.open('/notes/' + remote + '/edit', '_blank', 'noopener')),
            button('Save as copy', '', async () => {
                try {
                    const data = snapshot();
                    const files = new Map();
                    async function clone(n) {
                        const d = n.attrs?.data;
                        if (d?.file) {
                            if (!files.has(d.file)) {
                                const res = await fetch('/notes/' + id + '/files/' + d.file);
                                if (!res.ok) throw Error('File unavailable');
                                files.set(d.file, new File([await res.blob()], d.name));
                            }
                        }
                        for (const c of n.content || []) await clone(c);
                    }
                    await clone(data.content);
                    const copy = await request('draft', 'POST', {
                        ...data,
                        draft_key: uid(),
                        revision: 0,
                        content: { type: 'doc', content: [{ type: 'paragraph', attrs: { id: uid() } }] },
                    });
                    for (const [old, file] of files) {
                        const f = new FormData();
                        f.append('file', file);
                        const uploaded = await request(copy.id + '/files', 'POST', f);
                        data.content = JSON.parse(
                            JSON.stringify(data.content).replaceAll(old, uploaded.file),
                        );
                    }
                    await request(copy.id + '/document', 'PUT', {
                        ...data,
                        revision: copy.revision,
                        manual: true,
                        title: (data.title || 'Untitled') + ' (copy)',
                    });
                    dirty = false;
                    await local(key, null);
                    location.assign('/notes/' + copy.id + '/edit');
                } catch (e) {
                    alert(e.message);
                }
            }),
            button('Download draft', '', () => download('draft.json', JSON.stringify(snapshot()))),
        );
    }
    async function save(manual = true) {
        clearTimeout(timer);
        if (locked) return false;
        while (inFlight) {
            await inFlight;
            if (locked) return false;
            if (!dirty && !manual) return true;
        }
        if (!manual && !dirty && id) return true;
        const data = snapshot(),
            sent = generation;
        if (manual && !data.title.trim()) {
            inputs.title.focus();
            error.hidden = false;
            error.textContent = 'Enter a title to save the note.';
            return false;
        }
        status.dataset.state = 'busy';
        status.textContent = 'Saving…';
        error.hidden = true;
        inFlight = request(id ? id + '/document' : 'draft', id ? 'PUT' : 'POST', { ...data, manual })
            .then(async (r) => {
                id = r.id;
                revision = r.revision;
                initial.id = id;
                if (!initial.compact) {
                    if (key !== base + id) {
                        local(key, null).catch(() => {});
                        key = base + id;
                    }
                    history.replaceState(null, '', '/notes/' + id + '/edit');
                }
                dirty = generation !== sent;
                status.dataset.state = dirty ? 'busy' : 'ok';
                status.textContent = dirty ? 'Unsaved' : r.draft ? 'Draft saved' : '✓ Saved';
                if (dirty) {
                    stash();
                    clearTimeout(timer);
                    timer = setTimeout(() => save(false), 1500);
                } else await local(key, null).catch(() => {});
                if (manual && initial.compact && !dirty) location.reload();
                return true;
            })
            .catch((e) => {
                status.dataset.state = 'failed';
                status.textContent = 'Save failed';
                dirty = true;
                stash();
                if (e.status === 409) conflict(e.message, e.response.id);
                else {
                    locked = true;
                    error.hidden = false;
                    error.replaceChildren(
                        el('span', '', e.message + ' '),
                        button(
                            'Retry',
                            'arrow-clockwise',
                            () => {
                                locked = false;
                                save(manual);
                            },
                            true,
                        ),
                        button('Resume autosave', '', () => {
                            locked = false;
                            changed();
                        }),
                    );
                }
                return false;
            })
            .finally(() => (inFlight = null));
        return inFlight;
    }
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        e.stopPropagation();
        save(true);
    });
    root.querySelector('.nw-head').addEventListener('input', changed);
    root.querySelector('.nw-meta').addEventListener('input', changed);
    editor.on('update', ({ transaction }) => {
        if (
            !transaction.getMeta('preventUpdate') &&
            transaction.docChanged &&
            !transaction.getMeta('__uniqueIDTransaction')
        )
            changed();
    });
    status.textContent = id ? (initial.draft ? 'Draft saved' : '✓ Saved') : 'New note';
    window.addEventListener('beforeunload', (e) => {
        if (dirty || inFlight) {
            e.preventDefault();
            e.returnValue = true;
        }
    });
    local(key)
        .then((saved) => {
            if (!saved || dirty) return;
            locked = true;
            error.hidden = false;
            error.replaceChildren(
                el('span', '', 'Recover unsaved changes? '),
                button('Recover', '', () => {
                    error.hidden = true;
                    locked = false;
                    if (!id && saved.id) {
                        id = saved.id;
                        initial.id = id;
                        revision = saved.data.revision;
                    }
                    restore(saved.data);
                    if (revision !== saved.data.revision) conflict('Another version was saved.', id);
                }),
                button('Discard local draft', '', () => {
                    locked = false;
                    error.hidden = true;
                    local(key, null);
                }),
            );
        })
        .catch(() => {});
    return {
        save,
        snapshot,
        restore,
        changed,
        get hasChanges() {
            return dirty || !!inFlight;
        },
        get id() {
            return id;
        },
    };
}
