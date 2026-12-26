import { el, button, download, fullscreen, uid, safeColor } from './ui';
import DOMPurify from 'dompurify';
export const examples = {
    Flowchart: 'flowchart LR\n  A[Request] --> B{Valid?}\n  B -->|Yes| C[Process]\n  B -->|No| D[Reject]',
    Sequence: 'sequenceDiagram\n  Client->>API: Request\n  API-->>Client: Response',
    Class: 'classDiagram\n  Gateway <|.. Stripe\n  Gateway : +pay()',
    State: 'stateDiagram-v2\n  [*] --> Pending\n  Pending --> Paid\n  Paid --> [*]',
    ERD: 'erDiagram\n  USER ||--o{ ORDER : places',
};
const esc = (s) =>
    String(s || '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;');
export function visualSVG(graph) {
    const { nodes, edges } = graph;
    if (!nodes.length) return '';
    const left = Math.min(...nodes.map((n) => n.x)) - 24,
        top = Math.min(...nodes.map((n) => n.y)) - 24;
    const width = Math.max(...nodes.map((n) => n.x + n.width)) - left + 24,
        height = Math.max(...nodes.map((n) => n.y + n.height)) - top + 24;
    const node = (n) => {
        const { x, y, width: w, height: h } = n;
        const geometry =
            n.shape === 'Decision'
                ? '<polygon points="0,' +
                  h / 2 +
                  ' ' +
                  w / 2 +
                  ',0 ' +
                  w +
                  ',' +
                  h / 2 +
                  ' ' +
                  w / 2 +
                  ',' +
                  h +
                  '"/>'
                : n.shape === 'Database'
                  ? '<path d="M0 10 C0 -3 ' +
                    w +
                    ' -3 ' +
                    w +
                    ' 10 V' +
                    (h - 10) +
                    ' C' +
                    w +
                    ' ' +
                    (h + 2) +
                    ' 0 ' +
                    (h + 2) +
                    ' 0 ' +
                    (h - 10) +
                    ' Z M0 10 C0 23 ' +
                    w +
                    ' 23 ' +
                    w +
                    ' 10"/>'
                  : '<rect width="' +
                    w +
                    '" height="' +
                    h +
                    '" rx="' +
                    (['Start', 'End'].includes(n.shape) ? h / 2 : 8) +
                    '"/>';
        const lines = n.label
            .split('\n')
            .flatMap(
                (l) =>
                    l.match(
                        new RegExp('.{1,' + Math.max(6, Math.floor(w / 8.8)) + '}(?:\\s|$)|\\S+', 'g'),
                    ) || [''],
            );
        return (
            '<g transform="translate(' +
            x +
            ' ' +
            y +
            ')"><g stroke="' +
            safeColor(n.stroke) +
            '" stroke-width="1.5" fill="' +
            safeColor(n.color, '#e0eeff') +
            '">' +
            geometry +
            '</g>' +
            lines
                .map(
                    (l, i) =>
                        '<text x="' +
                        w / 2 +
                        '" y="' +
                        ((n.shape === 'Group' ? 18 : h / 2 + 5) + (i - (lines.length - 1) / 2) * 17) +
                        '">' +
                        esc(l) +
                        '</text>',
                )
                .join('') +
            '</g>'
        );
    };
    const ports = (n, port) =>
        ({
            left: [n.x, n.y + n.height / 2],
            right: [n.x + n.width, n.y + n.height / 2],
            top: [n.x + n.width / 2, n.y],
            bottom: [n.x + n.width / 2, n.y + n.height],
        })[port];
    const edge = (e) => {
        const a = nodes.find((n) => n.id === e.source),
            b = nodes.find((n) => n.id === e.target);
        if (!a || !b) return '';
        const [x, y] = ports(a, e.from) || ports(a, 'right'),
            [u, v] = ports(b, e.to) || ports(b, 'left');
        const mid = (x + u) / 2,
            cy = (y + v) / 2;
        const vertical = ['top', 'bottom'].includes(e.from),
            sideways = ['left', 'right'].includes(e.to);
        const path =
            vertical && sideways
                ? 'V' + v + ' H' + u
                : e.style === 'Straight'
                  ? 'L' + u + ' ' + v
                  : ['top', 'bottom'].includes(e.from)
                    ? 'V' + cy + ' H' + u + ' V' + v
                    : 'H' + mid + ' V' + v + ' H' + u;
        return (
            '<path d="M' +
            x +
            ' ' +
            y +
            path +
            '" stroke="' +
            safeColor(e.stroke, '#334155') +
            '" stroke-width="2" ' +
            (e.style === 'Dashed' ? 'stroke-dasharray="6 5"' : '') +
            ' fill="none" marker-end="url(#arrow)"/><text x="' +
            mid +
            '" y="' +
            ((vertical && sideways ? v : cy) - 6) +
            '" style="paint-order:stroke;stroke:white;stroke-width:6">' +
            esc(e.label) +
            '</text>'
        );
    };
    return (
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="' +
        [left, top, width, height].join(' ') +
        '" width="' +
        width +
        '" height="' +
        height +
        '" font-family="Segoe UI, sans-serif" font-size="15" font-weight="600" text-anchor="middle" fill="#142038"><defs><marker id="arrow" markerWidth="7" markerHeight="7" refX="6" refY="3" orient="auto"><path d="M0 0 L6 3 L0 6" fill="none" stroke="#334155"/></marker></defs>' +
        nodes
            .filter((n) => n.shape === 'Group')
            .map(node)
            .join('') +
        edges.map(edge).join('') +
        nodes
            .filter((n) => n.shape !== 'Group')
            .map(node)
            .join('') +
        '</svg>'
    );
}
async function mermaidSVG(source) {
    if (!source?.trim()) return '';
    if (
        source.length > 30000 ||
        /%%\s*\{|^\s*---|^\s*(click|linkStyle|style|classDef|href)\s|javascript:|@import|url\s*\(|<\s*\/?[a-z]+(?:\s|>)/i.test(
            source,
        ) ||
        source.split('\n').length > 550
    )
        throw Error(
            'Use plain Mermaid syntax without HTML, directives, external resources or click actions. Limit 550 lines and 30,000 characters.',
        );
    const m = (await import('mermaid')).default;
    m.initialize({
        startOnLoad: false,
        securityLevel: 'strict',
        htmlLabels: false,
        flowchart: { htmlLabels: false },
        maxEdges: 500,
        maxTextSize: 30000,
    });
    const { svg } = await m.render('m' + uid().replaceAll('-', ''), source);
    const safe = DOMPurify.sanitize(svg, {
        USE_PROFILES: { svg: true, svgFilters: true },
        FORBID_TAGS: ['script', 'foreignObject', 'a', 'image', 'use', 'animate', 'set'],
        FORBID_ATTR: ['href', 'xlink:href'],
    });
    if (/@import|url\(\s*[^#]/i.test(safe)) throw Error('External resources are disabled.');
    return safe;
}
export async function diagramView(dom, d, mermaid = false, editing = false) {
    const generation = uid();
    dom.dataset.draw = generation;
    try {
        const svg = mermaid ? await mermaidSVG(d.source) : visualSVG(d.graph || { nodes: [], edges: [] });
        if (dom.dataset.draw !== generation) return;
        dom.replaceChildren();
        if (!svg) {
            dom.append(
                el(
                    'p',
                    'p-3',
                    editing ? 'Start with a template or create your own diagram.' : 'No diagram yet.',
                ),
            );
            return;
        }
        const figure = el('figure'),
            frame = el('div', 'nw-figure'),
            tools = el('div', 'nw-zoom'),
            viewport = el('div', 'nw-viewport'),
            img = el('img');
        img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
        img.alt = d.alt || d.title || d.kind || 'Diagram';
        let scale = 1;
        const set = (v) => {
            scale = Math.min(5, Math.max(0.25, v));
            img.style.width = scale * 100 + '%';
            img.style.maxHeight = scale === 1 ? '62vh' : 'none';
        };
        set(1);
        tools.append(
            button('Zoom in', 'zoom-in', () => set(scale * 1.25), true),
            button('Zoom out', 'zoom-out', () => set(scale / 1.25), true),
            button('Fit', 'bounding-box', () => set(1), true),
            button('Fullscreen diagram', 'arrows-fullscreen', () => fullscreen(frame)),
            button('SVG', '', () => download('diagram.svg', svg, 'image/svg+xml')),
            button('PNG', '', () => {
                const canvas = el('canvas');
                const scale = Math.min(3, 4096 / Math.max(img.naturalWidth, img.naturalHeight));
                canvas.width = img.naturalWidth * scale;
                canvas.height = img.naturalHeight * scale;
                const c = canvas.getContext('2d');
                c.fillStyle = 'white';
                c.fillRect(0, 0, canvas.width, canvas.height);
                c.drawImage(img, 0, 0, canvas.width, canvas.height);
                canvas.toBlob((b) => download('diagram.png', b, 'image/png'));
            }),
        );
        viewport.append(img);
        frame.append(tools, viewport);
        if (d.title) figure.append(el('strong', '', d.title));
        if (d.description) figure.append(el('p', '', d.description));
        figure.append(frame, el('figcaption', '', d.caption));
        for (const k of ['steps', 'legend']) if (d[k]) figure.append(el('div', 'nw-steps', d[k]));
        if (+d.related) {
            const a = el('a', '', 'Related note');
            a.href = '/notes/' + Number(d.related);
            figure.append(a);
        }
        if (+d.lesson) {
            const a = el('a', 'ms-3', 'Related lesson');
            a.href = '/notes/lesson/' + Number(d.lesson);
            figure.append(a);
        }
        dom.append(figure);
    } catch (e) {
        if (dom.dataset.draw === generation)
            dom.replaceChildren(
                el(
                    'div',
                    'nw-validation',
                    editing
                        ? 'Diagram error — ' + e.message.slice(0, 350)
                        : 'Unable to render this diagram. Open the editor to correct its source.',
                ),
            );
    }
}
