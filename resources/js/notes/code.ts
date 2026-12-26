import { EditorView, basicSetup } from 'codemirror';
import { Compartment } from '@codemirror/state';
import { Decoration, keymap, ViewPlugin } from '@codemirror/view';
import { indentWithTab } from '@codemirror/commands';
import { indentUnit, StreamLanguage } from '@codemirror/language';
import { oneDark } from '@codemirror/theme-one-dark';
const stream = StreamLanguage.define;
const modes = {
    php: async (s) => (await import('@codemirror/lang-php')).php({ plain: !s.includes('<?') }),
    blade: async () => [
        (await import('@codemirror/lang-html')).html(),
        patterns(/@\w+|\{\{.*?\}\}|\{!!.*?!!\}/g),
    ],
    javascript: async () => (await import('@codemirror/lang-javascript')).javascript(),
    typescript: async () => (await import('@codemirror/lang-javascript')).javascript({ typescript: true }),
    sql: async () => (await import('@codemirror/lang-sql')).sql(),
    python: async () => (await import('@codemirror/lang-python')).python(),
    java: async () => (await import('@codemirror/lang-java')).java(),
    css: async () => (await import('@codemirror/lang-css')).css(),
    html: async () => (await import('@codemirror/lang-html')).html(),
    yaml: async () => (await import('@codemirror/lang-yaml')).yaml(),
    xml: async () => (await import('@codemirror/lang-xml')).xml(),
    json: async () => (await import('@codemirror/lang-json')).json(),
    bash: async () => stream((await import('@codemirror/legacy-modes/mode/shell')).shell),
    dockerfile: async () => stream((await import('@codemirror/legacy-modes/mode/dockerfile')).dockerFile),
    powershell: async () => stream((await import('@codemirror/legacy-modes/mode/powershell')).powerShell),
    mermaid: async () =>
        patterns(
            /\b(?:flowchart|graph|sequenceDiagram|classDiagram|stateDiagram|erDiagram|participant|class|subgraph|end|alt|else|loop|note|as|direction|LR|TD)\b|-->>?|->>|---/gi,
        ),
};
function patterns(re) {
    const draw = (view) =>
        Decoration.set(
            [...view.state.doc.toString().matchAll(re)].map((m) =>
                Decoration.mark({ class: 'nw-token' }).range(m.index, m.index + m[0].length),
            ),
        );
    return ViewPlugin.fromClass(
        class {
            constructor(v) {
                this.set = draw(v);
            }
            update(u) {
                if (u.docChanged) this.set = draw(u.view);
            }
        },
        { decorations: (v) => v.set },
    );
}
export function mount(parent, d, write) {
    const config = new Compartment(),
        lang = new Compartment();
    let last,
        updating = false,
        version = 0;
    const view = new EditorView({
        parent,
        doc: d.source || '',
        extensions: [
            basicSetup,
            config.of([]),
            lang.of([]),
            keymap.of([indentWithTab]),
            EditorView.contentAttributes.of({ 'aria-label': 'Source code' }),
            EditorView.updateListener.of((u) => {
                if (u.docChanged && !updating) write(u.state.doc.toString());
            }),
        ],
    });
    function update(d) {
        const key = [d.language, d.theme, d.indent, d.wrap, d.lines, d.height].join('/');
        if (view.state.doc.toString() !== (d.source || '').replace(/\r\n?/g, '\n')) {
            updating = true;
            view.dispatch({ changes: { from: 0, to: view.state.doc.length, insert: d.source || '' } });
            updating = false;
        }
        if (key === last) return;
        last = key;
        parent.classList.toggle('dark-source', d.theme !== 'light');
        const epoch = ++version;
        modes[d.language]?.(d.source || '').then((ext) => {
            if (version === epoch) view.dispatch({ effects: lang.reconfigure(ext) });
        });
        const lines = (d.lines || '').split(',').map(Number);
        view.dispatch({
            effects: config.reconfigure([
                d.theme === 'light' ? [] : oneDark,
                d.wrap === 'On' ? EditorView.lineWrapping : [],
                indentUnit.of(d.indent === '2' ? '  ' : '    '),
                EditorView.decorations.compute(['doc'], (state) =>
                    Decoration.set(
                        lines
                            .filter((n) => Number.isInteger(n) && n > 0 && n <= state.doc.lines)
                            .map((n) =>
                                Decoration.line({ class: 'nw-highlight-line' }).range(state.doc.line(n).from),
                            ),
                        true,
                    ),
                ),
                EditorView.theme({
                    '&': { fontSize: '15px' },
                    '.cm-content': { padding: '12px 0' },
                    '.cm-scroller': {
                        maxHeight: Math.min(1200, Math.max(100, +d.height || 360)) + 'px',
                        overflow: 'auto',
                        fontFamily: 'Consolas, monospace',
                    },
                }),
            ]),
        });
        if (!modes[d.language]) view.dispatch({ effects: lang.reconfigure([]) });
    }
    update(d);
    return {
        update,
        destroy() {
            version++;
            view.destroy();
        },
        focus: () => view.focus(),
    };
}
