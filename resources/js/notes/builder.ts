import { Graph, History, Transform, Snapline, Selection } from '@antv/x6';
import { button, el, modal, field, uid, colors } from './ui';
const shapes = [
    'Start',
    'End',
    'Process',
    'Decision',
    'Database',
    'Server',
    'API',
    'Service',
    'Cache',
    'Queue',
    'Client',
    'Load Balancer',
    'Class',
    'Interface',
    'External System',
    'Text',
    'Group',
];
const templates = {
    'HTTP request lifecycle': 'Client|DNS|Server|Response',
    'Laravel request lifecycle': 'public/index.php|Middleware|Router|Controller|Response',
    'Authentication and authorization': 'Credentials|Authenticated?|Check policy|Authorized?|Resource',
    'Database transactions': 'Begin|Update rows|Valid?|Commit',
    'Race conditions': 'Read balance|Concurrent update|Stale write|Lost update',
    'Optimistic locking': 'Read version|Compare version|Unchanged?|Update version',
    'Pessimistic locking': 'Begin|SELECT FOR UPDATE|Write|Commit',
    'Payment processing': 'Request|Idempotency key|Approved?|Capture|Receipt',
    'Notification systems': 'Event|Queue|Worker|Channel',
    Microservices: 'Client|API gateway|Order service|Payment service',
    'Load balancing': 'Client|Load Balancer|Server pool|Database',
    'Caching strategies': 'Request|Cache hit?|Return cached data',
    'Order processing': 'Order|Reserve stock|Charge|Ship',
    'Database relationships': 'Customer|Order|Order item|Product',
    'Event-driven architecture': 'Producer|Event bus|Consumer|Projection',
    'Design patterns': 'Client|Interface|Strategy|Implementation',
    'Sequence diagram': 'Client|API|Database|API|Client',
    'Class diagram': 'Interface|Abstract class|Concrete class',
    'State diagram': 'Start|Pending|Processing|Complete|End',
    Architecture: 'Client|Load Balancer|API|Cache|Database',
};
const presets = { ERD: 'Database relationships' };
function makeNode(shape, label, x, y) {
    return {
        id: uid(),
        shape,
        label,
        x,
        y,
        width: shape === 'Group' ? 400 : shape === 'Decision' ? 202 : 168,
        height: shape === 'Group' ? 200 : shape === 'Decision' ? 110 : 68,
        color: shape === 'Group' ? '#f4f5fa' : colors[1 + (shapes.indexOf(shape) % 7)],
        stroke: '#6656db',
    };
}
export function template(key) {
    const nodes = [],
        edges = [];
    const connect = (a, b, label = '', from = 'right', to = 'left') =>
        edges.push({
            id: uid(),
            source: a.id,
            target: b.id,
            from,
            to,
            label,
            style: 'Elbow',
            stroke: '#334155',
        });
    let last;
    for (const [i, label] of templates[key].split('|').entries()) {
        const n = makeNode(
            label.endsWith('?')
                ? 'Decision'
                : shapes.includes(label)
                  ? label
                  : key === 'Database relationships'
                    ? 'Database'
                    : 'Process',
            label,
            45 + 275 * i,
            140,
        );
        nodes.push(n);
        if (last)
            connect(
                last,
                n,
                last.shape === 'Decision'
                    ? 'Yes'
                    : key === 'Database relationships'
                      ? '1 : N'
                      : key === 'Sequence diagram'
                        ? ['', 'Request', 'Query', 'Rows', 'Response'][i]
                        : '',
            );
        if (n.shape === 'Decision') {
            const alt = makeNode(
                'Process',
                {
                    'Cache hit?': 'Query database',
                    'Approved?': 'Decline',
                    'Valid?': 'Rollback',
                    'Unchanged?': 'Retry',
                }[label] || 'Deny access',
                n.x + 16,
                350,
            );
            nodes.push(alt);
            connect(n, alt, 'No', 'bottom', 'top');
        }
        last = n;
    }
    return { nodes, edges };
}
const ports = ['left', 'right', 'top', 'bottom'];
const elbow = { name: 'orth', args: { padding: 8 } };
export function builder(d, save) {
    const { box, body, top } = modal(d.kind || 'Visual diagram', true);
    box.classList.add('nw-builder');
    const bar = el('div', 'nw-builder-tools'),
        canvas = el('div', 'nw-graph'),
        side = el('div', 'nw-graph-side'),
        stage = el('div', 'nw-graph-stage');
    // X6 autoResize measures the parent. Keep that parent inside the canvas grid cell.
    const viewport = el('div', 'nw-graph-viewport');
    viewport.append(canvas);
    stage.append(viewport, side);
    body.append(bar, stage);
    const graph = new Graph({
        container: canvas,
        autoResize: true,
        grid: { visible: true, size: 10 },
        panning: true,
        mousewheel: { enabled: true, modifiers: ['ctrl', 'meta'] },
        embedding: {
            enabled: true,
            findParent({ node }) {
                return graph
                    .getNodes()
                    .filter(
                        (n) =>
                            n.getData()?.shape === 'Group' &&
                            n !== node &&
                            n.getBBox().containsRect(node.getBBox()),
                    );
            },
        },
        connecting: {
            allowBlank: false,
            allowLoop: false,
            allowEdge: false,
            allowNode: false,
            snap: true,
            router: elbow,
            connector: 'rounded',
            createEdge() {
                return graph.createEdge({
                    id: uid(),
                    attrs: { line: { stroke: '#334155', targetMarker: 'classic' } },
                });
            },
        },
    });
    graph
        .use(new History())
        .use(new Transform({ resizing: { enabled: true, minWidth: 60, minHeight: 36 } }))
        .use(new Snapline({ enabled: true }))
        .use(new Selection({ enabled: true, multiple: false }));
    const add = (n) => {
        const shape =
            n.shape === 'Decision' ? 'polygon' : ['Start', 'End'].includes(n.shape) ? 'ellipse' : 'rect';
        return graph.addNode({
            id: n.id,
            x: n.x,
            y: n.y,
            width: n.width,
            height: n.height,
            shape,
            data: { shape: n.shape },
            label: n.label,
            zIndex: n.shape === 'Group' ? -1 : 1,
            attrs: {
                body: {
                    fill: n.color,
                    stroke: n.stroke,
                    strokeWidth: 1.6,
                    rx: n.shape === 'Database' ? 22 : 8,
                    ry: 8,
                    ...(shape === 'polygon' ? { refPoints: '0,10 10,0 20,10 10,20' } : {}),
                },
                text: {
                    fill: '#162039',
                    fontSize: 14,
                    fontWeight: 600,
                    textWrap: { width: -12, height: -6 },
                },
            },
            ports: {
                groups: Object.fromEntries(
                    ports.map((p) => [
                        p,
                        {
                            position: p,
                            attrs: { circle: { r: 4, magnet: true, stroke: '#6552d4', fill: '#fff' } },
                        },
                    ]),
                ),
                items: ports.map((id) => ({ id, group: id })),
            },
        });
    };
    const edge = (e) =>
        graph.addEdge({
            id: e.id,
            source: { cell: e.source, port: e.from },
            target: { cell: e.target, port: e.to },
            labels: [e.label || ''],
            data: { style: e.style },
            router: e.style === 'Straight' ? 'normal' : elbow,
            connector: 'rounded',
            attrs: {
                line: {
                    stroke: e.stroke,
                    strokeDasharray: e.style === 'Dashed' ? '5 4' : '',
                    targetMarker: 'classic',
                },
            },
        });
    const nodeData = (n) => ({
        id: n.id,
        ...n.position(),
        ...n.size(),
        shape: n.getData().shape,
        label: String(n.attr('text/text') || ''),
        color: n.attr('body/fill'),
        stroke: n.attr('body/stroke'),
        ...(n.getParentId() ? { parent: n.getParentId() } : {}),
    });
    function read() {
        return {
            nodes: graph.getNodes().map(nodeData),
            edges: graph.getEdges().map((e) => ({
                id: e.id,
                source: e.getSourceCellId(),
                target: e.getTargetCellId(),
                from: e.getSourcePortId() || 'right',
                to: e.getTargetPortId() || 'left',
                label: e.getLabels()[0]?.attrs?.label?.text || '',
                style: e.getData()?.style || 'Elbow',
                stroke: e.attr('line/stroke') || '#334155',
            })),
        };
    }
    function load(g) {
        graph.clearCells();
        g.nodes.forEach(add);
        g.edges.forEach(edge);
        for (const n of g.nodes) if (n.parent) graph.getCellById(n.parent)?.addChild(graph.getCellById(n.id));
        fit();
    }
    function fit() {
        requestAnimationFrame(() => {
            if (graph.getNodes().length) graph.zoomToFit({ padding: 35, maxScale: 1 });
        });
    }
    const type = field('Shape', 'Process', () => {}, shapes);
    type.lastChild.ariaLabel = 'Shape';
    const palette = el('div', 'nw-palette');
    const shortcuts = el('div', 'nw-shapes');
    const dragType = 'application/x-backend-lab-shape';
    function shapeButton(title, icon, shape) {
        const b = button(title, icon, () => create(shape()), true);
        b.draggable = true;
        b.ondragstart = (e) => e.dataTransfer.setData(dragType, shape());
        return b;
    }
    for (const [name, icon] of [
        ['Start', 'circle'],
        ['Process', 'square'],
        ['Decision', 'diamond'],
        ['End', 'circle-fill'],
    ]) {
        shortcuts.append(shapeButton(name, icon, () => name));
    }
    const drag = shapeButton('Add node', 'plus-lg', () => type.lastChild.value);
    palette.append(shortcuts, type, drag);
    function place(n) {
        const area = graph.getGraphArea();
        const occupied = graph.getNodes().map((cell) => cell.getBBox());
        const gap = 48;
        const start = area.x + gap;
        const limit = area.x + area.width - gap;
        let x = start,
            y = area.y + gap + Math.max(0, (110 - n.height) / 2);
        // Advance past occupied rectangles, wrapping to the next free row.
        while (true) {
            const hit = occupied.find(
                (r) =>
                    x < r.x + r.width + gap &&
                    x + n.width + gap > r.x &&
                    y < r.y + r.height + gap &&
                    y + n.height + gap > r.y,
            );
            if (!hit) break;
            x = hit.x + hit.width + gap;
            if (x + n.width > limit) {
                x = start;
                y = Math.max(y + n.height + gap, hit.y + hit.height + gap);
            }
        }
        n.x = x;
        n.y = y;
        return x + n.width > limit || y + n.height > area.y + area.height - gap;
    }
    function create(shape, point = null) {
        const n = makeNode(shape, shape, 0, 0);
        if (point) {
            n.x = point.x - n.width / 2;
            n.y = point.y - n.height / 2;
        } else if (place(n)) {
            fit();
        }
        const cell = add(n);
        select(cell);
        editLabel(cell);
    }
    canvas.ondragover = (e) => {
        if (e.dataTransfer.types.includes(dragType)) e.preventDefault();
    };
    canvas.ondrop = (e) => {
        e.preventDefault();
        const name = e.dataTransfer.getData(dragType);
        if (shapes.includes(name)) create(name, graph.clientToLocal(e.clientX, e.clientY));
    };
    let activeEdit;
    function editLabel(cell) {
        activeEdit?.finish();
        const input = el('textarea', 'nw-shape-label');
        input.ariaLabel = 'Shape text';
        input.value = cell.attr('text/text') || '';
        input.rows = 1;
        const position = () => {
            const r = graph.localToGraph(cell.getBBox());
            const width = Math.min(viewport.clientWidth, Math.max(100, r.width - 18));
            input.style.width = width + 'px';
            input.style.height = 'auto';
            const height = Math.min(Math.max(34, input.scrollHeight + 4), Math.max(60, r.height));
            input.style.height = height + 'px';
            input.style.left =
                Math.max(0, Math.min(viewport.clientWidth - width, r.x + (r.width - width) / 2)) + 'px';
            input.style.top =
                Math.max(0, Math.min(viewport.clientHeight - height, r.y + (r.height - height) / 2)) + 'px';
        };
        const finish = (commit = true) => {
            if (activeEdit?.input !== input) return;
            activeEdit = null;
            input.onblur = null;
            input.remove();
            if (commit && input.value !== cell.attr('text/text')) cell.attr('text/text', input.value);
            side.querySelector('textarea').value = cell.attr('text/text') || '';
        };
        activeEdit = { input, finish, position };
        input.oninput = () => {
            side.querySelector('textarea').value = input.value;
            position();
        };
        input.onblur = () => finish();
        input.onkeydown = (event) => {
            if (event.isComposing) return;
            if (event.key === 'Escape' || (event.key === 'Enter' && !event.shiftKey)) {
                event.preventDefault();
                event.stopPropagation();
                finish(event.key === 'Enter');
            }
        };
        viewport.append(input);
        position();
        input.focus({ preventScroll: true });
        input.select();
    }
    for (const event of ['scale', 'translate', 'resize']) graph.on(event, () => activeEdit?.position());
    graph.on('node:dblclick', ({ node }) => {
        select(node);
        editLabel(node);
    });
    function select(cell) {
        activeEdit?.finish();
        side.scrollTop = 0;
        side.replaceChildren(
            palette,
            el(
                'small',
                '',
                'Click or drag a shape to add it. Double-click to edit text. Drag between dots to connect.',
            ),
        );
        if (!cell) return;
        const isNode = cell.isNode();
        const label = isNode ? cell.attr('text/text') : cell.getLabels()[0]?.attrs?.label?.text;
        side.append(
            field(
                'Label',
                label || '',
                (v) => (isNode ? cell.attr('text/text', v) : cell.setLabels([v])),
                'area',
            ),
        );
        side.querySelector('textarea').ariaLabel = 'Label';
        if (isNode) {
            side.append(
                field(
                    'Shape type',
                    cell.getData().shape,
                    (v) => {
                        const g = read();
                        g.nodes.find((n) => n.id === cell.id).shape = v;
                        graph.startBatch('reshape');
                        load(g);
                        graph.stopBatch('reshape');
                        select(graph.getCellById(cell.id));
                    },
                    shapes,
                ),
                field('Background', cell.attr('body/fill'), (v) => cell.attr('body/fill', v), 'color'),
            );
            const options = graph
                .getNodes()
                .filter((n) => n !== cell)
                .map((n) => [n.attr('text/text'), n.id]);
            if (options.length)
                side.append(
                    field(
                        'Connect to',
                        '',
                        (target) => {
                            if (target)
                                edge({
                                    id: uid(),
                                    source: cell.id,
                                    target,
                                    from: 'right',
                                    to: 'left',
                                    stroke: '#334155',
                                    style: 'Elbow',
                                });
                        },
                        [['Choose a node', ''], ...options],
                    ),
                );
            side.append(
                button(
                    'Duplicate node',
                    'copy',
                    () => {
                        const n = nodeData(cell);
                        n.id = uid();
                        if (place(n)) fit();
                        select(add(n));
                    },
                    true,
                ),
            );
        } else
            side.append(
                field(
                    'Line style',
                    cell.getData()?.style || 'Elbow',
                    (v) => {
                        cell.setData({ style: v });
                        cell.setRouter(v === 'Straight' ? 'normal' : elbow);
                        cell.attr('line/strokeDasharray', v === 'Dashed' ? '5 4' : '');
                    },
                    ['Elbow', 'Straight', 'Dashed'],
                ),
            );
        const prop = isNode ? 'body/stroke' : 'line/stroke';
        side.append(
            field('Stroke', cell.attr(prop), (v) => cell.attr(prop, v), 'color'),
            button(
                'Delete',
                'trash',
                () => {
                    cell.remove();
                    select(null);
                },
                true,
            ),
        );
    }
    graph.on('cell:click', ({ cell }) => select(cell));
    graph.on('blank:click', () => select(null));
    const presetsMenu = field(
        '',
        '',
        (v) => {
            if (v && (!graph.getNodes().length || confirm('Replace this diagram with the template?'))) {
                graph.startBatch('template');
                load(template(v));
                graph.stopBatch('template');
                select(null);
            }
        },
        [['Use a template', ''], ...Object.keys(templates)],
    );
    presetsMenu.lastChild.ariaLabel = 'Diagram template';
    bar.append(
        presetsMenu,
        button('Undo', 'arrow-counterclockwise', () => {
            graph.undo();
            select(null);
        }),
        button('Redo', 'arrow-clockwise', () => {
            graph.redo();
            select(null);
        }),
        button('Zoom in', 'zoom-in', () => graph.zoom(0.15)),
        button('Zoom out', 'zoom-out', () => graph.zoom(-0.15)),
        button('Fit', 'bounding-box', fit, true),
        button('Fullscreen', 'arrows-fullscreen', () => {
            box.classList.toggle('max');
            setTimeout(fit, 50);
        }),
    );
    const apply = button(
        'Apply diagram',
        'check2',
        () => {
            activeEdit?.finish();
            save({ graph: read() });
            box.close();
        },
        true,
    );
    apply.className = 'primary';
    bar.append(apply);
    select(null);
    load(
        d.graph?.nodes?.length
            ? d.graph
            : templates[presets[d.kind] || d.kind]
              ? template(presets[d.kind] || d.kind)
              : { nodes: [], edges: [] },
    );
    graph.cleanHistory();
    box.addEventListener('close', () => graph.dispose());
}
