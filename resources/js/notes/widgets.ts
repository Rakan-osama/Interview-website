import { el, button, names, field, tones, languages, download, fullscreen, modal, request } from './ui';
import { paint, codeBlock } from './blocks';
export function widget({ node, editor, getPos }, ctx) {
    const dom = el('div', 'nw-widget'),
        type = node.type.name;
    dom.contentEditable = 'false';
    let data = node.attrs.data,
        cm,
        dead = false,
        loading = false,
        delay;
    const update = (patch) => ctx.setData(getPos(), patch);
    function select(explicit = false) {
        editor.commands.setNodeSelection(getPos());
        if (explicit) ctx.inspect(true);
    }
    const head = el('div', 'nw-widget-bar'),
        body = el('div', 'nw-widget-body'),
        preview = el();
    const isCode = ['codePanel', 'mermaid', 'terminal', 'jsonView'].includes(type);
    const lang = () =>
        type === 'mermaid'
            ? 'mermaid'
            : type === 'terminal'
              ? 'bash'
              : type === 'jsonView'
                ? 'json'
                : data.language || 'php';
    const config = () => ({ ...data, language: lang() });
    const label = el('strong', 'me-auto');
    function refresh() {
        label.textContent = data.filename || data.title || names[type];
        if (isCode) {
            if (cm) cm.update(config());
            else if (!loading) {
                const source = data.source || '',
                    pre = el('pre', 'nw-code-rest'),
                    code = el('code', '', source || 'Click to edit ' + names[type]);
                if (source && window.hljs?.getLanguage(lang()))
                    code.innerHTML = window.hljs.highlight(source, {
                        language: lang(),
                        ignoreIllegals: true,
                    }).value;
                const lineNumbers = el(
                    'span',
                    'code-lines',
                    source
                        .split('\n')
                        .map((_, i) => i + 1)
                        .join('\n'),
                );
                lineNumbers.ariaHidden = 'true';
                pre.append(lineNumbers, code);
                body.replaceChildren(pre);
            }
            const select = head.querySelector('select');
            if (select) select.value = lang();
            if (type === 'mermaid') {
                clearTimeout(delay);
                delay = setTimeout(async () => {
                    if (!dead) (await import('./diagrams')).diagramView(preview, data, true, true);
                }, 380);
            }
            if (type === 'jsonView') paint(preview, type, data, ctx.initial.id);
        } else if (type === 'diagram')
            import('./diagrams').then((m) => m.diagramView(body, data, false, true));
        else paint(body, type, data, ctx.initial.id);
    }
    async function editCode() {
        if (cm) return cm.focus();
        if (loading) return;
        loading = true;
        const mod = await import('./code');
        if (dead) return;
        body.replaceChildren();
        cm = mod.mount(body, config(), (source) => update({ source }));
        cm.focus();
    }
    head.append(label);
    if (isCode) {
        if (type === 'codePanel') {
            const f = field('', lang(), (language) => update({ language }), languages);
            const select = f.firstChild;
            select.ariaLabel = 'Code language';
            head.append(select);
        }
        head.append(
            button('Edit source', 'pencil', editCode),
            button('Copy code', 'copy', async (ev) => {
                const b = ev.currentTarget;
                await navigator.clipboard.writeText(data.source || '');
                b.textContent = 'Copied';
                setTimeout(() => b.replaceChildren(el('i', 'bi bi-copy')), 1400);
            }),
            button('Download code', 'download', () =>
                download(data.filename || 'code.' + lang(), data.source || ''),
            ),
            button('Fullscreen code', 'arrows-fullscreen', () => fullscreen(dom)),
        );
        body.onclick = () => {
            if (!cm) editCode();
        };
    }
    if (type === 'diagram') {
        const editDiagram = async () => {
            const mod = await import('./builder');
            if (!dead) mod.builder(data, update);
        };
        head.append(button('Edit diagram', 'pencil', editDiagram, true));
        body.onclick = (event) => {
            if (!data.graph?.nodes?.length && !event.target.closest('button,a')) editDiagram();
        };
        body.ondblclick = (event) => {
            if (event.target.closest('.nw-viewport img')) editDiagram();
        };
    }
    head.append(button('Block settings', 'sliders', () => select(true)));
    dom.append(head, body, preview);
    dom.classList.toggle('nw-source', isCode);
    dom.onmousedown = (e) => {
        if (!e.target.closest('button,input,select,textarea,.cm-editor')) select();
    };
    refresh();
    return {
        dom,
        stopEvent: () => true,
        ignoreMutation: () => true,
        selectNode() {
            dom.classList.add('ProseMirror-selectednode');
        },
        deselectNode() {
            dom.classList.remove('ProseMirror-selectednode');
        },
        update(next) {
            if (next.type !== node.type || next.attrs.id !== node.attrs.id) return false;
            if (next.attrs.data !== data) {
                data = next.attrs.data;
                refresh();
            }
            return true;
        },
        destroy() {
            dead = true;
            clearTimeout(delay);
            cm?.destroy();
        },
    };
}
const fields = {
    codePanel: 'filename language theme indent wrap lines height title description',
    callout: 'kind title color icon',
    toggle: 'title',
    media: 'alt caption width alignment',
    attachment: 'title',
    api: 'method url description auth headers request response codes',
    comparison: 'title leftTitle left rightTitle right',
    terminal: 'title',
    jsonView: 'title',
    diagram: 'title description caption alt steps legend related lesson',
    mermaid: 'title description caption alt steps legend related lesson',
    flashcard: 'front back topic',
    question: 'question difficulty topic answer explanation',
    hiddenAnswer: 'question answer explanation',
};
const options = {
    language: languages,
    theme: ['dark', 'light'],
    indent: ['4', '2'],
    wrap: ['Off', 'On'],
    height: 'number',
    width: 'number',
    alignment: ['center', 'left', 'right'],
    color: 'color',
    kind: Object.keys(tones),
    icon: [...new Set(Object.values(tones).map((a) => a[0]))],
    method: ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS', 'HEAD'],
    difficulty: ['Junior', 'Mid-level', 'Senior'],
};
const labels = {
    url: 'Endpoint URL',
    lines: 'Highlight lines (1,3,5)',
    height: 'Max height (px)',
    width: 'Width (%)',
    alt: 'Alternative text',
    auth: 'Authentication',
    codes: 'Status codes',
    request: 'Request body',
    response: 'Response example',
    headers: 'Request headers',
    leftTitle: 'Left heading',
    rightTitle: 'Right heading',
    steps: 'Step explanations',
    related: 'Related note',
    lesson: 'Related lesson',
};
export function settings(panel, ctx, { node, pos }) {
    const type = node.type.name,
        d = node.attrs.data;
    const update = (patch) => ctx.setData(pos, patch);
    if (type === 'diagram')
        panel.append(
            button(
                'Edit diagram',
                'diagram-3',
                async () => {
                    const mod = await import('./builder');
                    mod.builder(ctx.blockAt(pos).node.attrs.data, update);
                },
                true,
            ),
        );
    if (type === 'mermaid')
        panel.append(
            button(
                'Mermaid examples',
                'diagram-2',
                async () => {
                    const { examples } = await import('./diagrams');
                    const { box, body } = modal('Mermaid examples');
                    for (const [name, source] of Object.entries(examples))
                        body.append(
                            button(name, '', () => {
                                update({ source });
                                box.close();
                            }),
                        );
                },
                true,
            ),
        );
    if (type === 'jsonView')
        panel.append(
            button(
                'Format JSON',
                'braces',
                () => {
                    try {
                        update({
                            source: JSON.stringify(
                                JSON.parse(ctx.blockAt(pos).node.attrs.data.source),
                                null,
                                2,
                            ),
                        });
                    } catch (e) {
                        alert(e.message);
                    }
                },
                true,
            ),
        );
    for (const k of fields[type].split(' ')) {
        const input = field(
            labels[k] || k.charAt(0).toUpperCase() + k.slice(1),
            d[k] ??
                {
                    language: 'php',
                    theme: 'dark',
                    indent: '4',
                    height: 360,
                    wrap: 'Off',
                    width: 100,
                    method: 'GET',
                    alignment: 'center',
                    difficulty: 'Junior',
                    color: tones[d.kind]?.[1],
                    icon: tones[d.kind]?.[0],
                }[k],
            (v) => {
                update(k === 'kind' ? { kind: v, color: tones[v][1], icon: tones[v][0] } : { [k]: v });
                if (k === 'kind') if (explicit) ctx.inspect(true);
            },
            ['related', 'lesson'].includes(k)
                ? [['None', '']]
                : options[k] ||
                      ('description explanation request response headers codes steps left right front back question answer'
                          .split(' ')
                          .includes(k)
                          ? 'area'
                          : null),
        );
        if (['related', 'lesson'].includes(k))
            request('lookup?type=' + k).then((rows) => {
                for (const r of rows) input.lastChild.append(new Option(r.title, r.id, false, r.id == d[k]));
            });
        panel.append(input);
    }
}
