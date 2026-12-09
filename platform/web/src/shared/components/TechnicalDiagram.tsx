import { Maximize2, X } from "lucide-react";
import { useId, useRef } from "react";
import type { LessonVisual } from "../../entities/curriculum";

const NODE_WIDTH = 176;
const NODE_HEIGHT = 76;
type VisualNode = LessonVisual["data"]["nodes"][number];
type PositionedNode = VisualNode & { x: number; y: number };

export function TechnicalDiagram({ visual }: { visual: LessonVisual }) {
  const id = useId();
  const dialog = useRef<HTMLDialogElement>(null);
  return <figure className={`technical-diagram diagram-${visual.kind}`} aria-labelledby={`${id}-heading`}>
    <div className="diagram-header"><strong id={`${id}-heading`}>{visual.title}</strong>
      <button type="button" className="diagram-expand" onClick={() => dialog.current?.showModal()}><Maximize2 size={15} /> Expand</button></div>
    <DiagramCanvas visual={visual} />
    {visual.data.annotations?.map((annotation) => <aside className="diagram-annotation" key={`${annotation.label}-${annotation.text}`}><strong>{annotation.label}</strong><span>{annotation.text}</span></aside>)}
    <figcaption>{visual.caption}</figcaption>
    <details><summary>Read diagram description</summary><p>{visual.altText}</p></details>
    <dialog ref={dialog} className="diagram-dialog" aria-labelledby={`${id}-expanded`}>
      <div className="diagram-header"><strong id={`${id}-expanded`}>{visual.title}</strong>
        <button type="button" className="diagram-expand" onClick={() => dialog.current?.close()}><X size={18} /> Close</button></div>
      <DiagramCanvas visual={visual} />
      <p>{visual.altText}</p>
    </dialog>
  </figure>;
}

function DiagramCanvas({ visual }: { visual: LessonVisual }) {
  const id = useId().replaceAll(":", "");
  const { nodes, width, height } = placeNodes(visual);
  const byId = new Map(nodes.map((node) => [node.id, node]));
  return <div className="diagram-canvas" tabIndex={0} role="region" aria-label={visual.title}>
    <svg viewBox={`0 0 ${width} ${height}`} role="img" aria-labelledby={`${id}-title ${id}-description`} style={{ minWidth: Math.min(width, 660) }}>
      <title id={`${id}-title`}>{visual.title}</title>
      <desc id={`${id}-description`}>{visual.altText}</desc>
      <defs><marker id={`${id}-arrow`} viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto">
        <path d="M 0 0 L 10 5 L 0 10 z" />
      </marker></defs>
      {visual.data.edges.map((edge, index) => {
        const start = byId.get(edge.from);
        const end = byId.get(edge.to);
        if (!start || !end) return null;
        const { path, labelX, labelY } = connection(start, end);
        return <g key={`${edge.from}-${edge.to}-${index}`} className="diagram-edge">
          <path d={path} markerEnd={`url(#${id}-arrow)`} />
          {edge.label && <text x={labelX} y={labelY} textAnchor="middle">{edge.label}</text>}
        </g>;
      })}
      {nodes.map((node) => <DiagramNode key={node.id} node={node} kind={visual.kind} />)}
    </svg>
  </div>;
}

function DiagramNode({ node, kind }: { node: PositionedNode; kind: LessonVisual["kind"] }) {
  const lines = splitLabel(node.label);
  return <g className={`diagram-node group-${node.group ?? "process"}`}>
    <rect x={node.x - NODE_WIDTH / 2} y={node.y - NODE_HEIGHT / 2} width={NODE_WIDTH} height={NODE_HEIGHT}
      rx={kind === "state-machine" || kind === "state" ? 23 : 12} />
    {lines.map((line, index) => <text key={`${index}-${line}`} x={node.x} y={node.y + (index - (lines.length - 1) / 2) * 17 + 5} textAnchor="middle">{line}</text>)}
  </g>;
}

function placeNodes(visual: LessonVisual): { width: number; height: number; nodes: PositionedNode[] } {
  const { nodes, width, height } = visual.data;
  if (width && height && nodes.every((node) => node.x !== undefined && node.y !== undefined)) {
    return { width, height, nodes: nodes.map((node) => ({ ...node, x: node.x!, y: node.y! })) };
  }
  if (nodes.length === 4 && ["comparison", "state-machine", "state"].includes(visual.kind)) {
    const fork = [[110, 148], [365, 64], [365, 232], [620, 148]];
    const state = [fork[0], fork[1], fork[3], fork[2]];
    const positions = visual.kind === "comparison" ? fork : state;
    return { width: 730, height: 296, nodes: nodes.map((node, index) => ({ ...node, x: positions[index][0], y: positions[index][1] })) };
  }
  const columns = Math.max(1, Math.min(nodes.length, ["architecture", "entity-relationship"].includes(visual.kind) ? 3 : 4));
  const rows = Math.max(1, Math.ceil(nodes.length / columns));
  return {
    width: columns * 225, height: rows * 145,
    nodes: nodes.map((node, index) => {
      const row = Math.floor(index / columns);
      const column = row % 2 ? columns - index % columns - 1 : index % columns;
      return { ...node, x: 112 + column * 225, y: 72 + row * 145 };
    }),
  };
}

function connection(start: PositionedNode, end: PositionedNode) {
  if (start.id === end.id) {
    return { path: `M ${start.x - 30} ${start.y - 38} C ${start.x - 62} ${start.y - 78}, ${start.x + 62} ${start.y - 78}, ${start.x + 30} ${start.y - 38}`, labelX: start.x, labelY: start.y - 71 };
  }
  const dx = end.x - start.x;
  const dy = end.y - start.y;
  if (Math.abs(dy) >= Math.abs(dx) * .6) {
    const direction = Math.sign(dy);
    const y1 = start.y + direction * NODE_HEIGHT / 2;
    const y2 = end.y - direction * (NODE_HEIGHT / 2 + 3);
    const middle = (y1 + y2) / 2;
    return { path: `M ${start.x} ${y1} C ${start.x} ${middle}, ${end.x} ${middle}, ${end.x} ${y2}`, labelX: (start.x + end.x) / 2, labelY: middle - 7 };
  }
  const direction = Math.sign(dx);
  const x1 = start.x + direction * NODE_WIDTH / 2;
  const x2 = end.x - direction * (NODE_WIDTH / 2 + 3);
  const middle = (x1 + x2) / 2;
  return { path: `M ${x1} ${start.y} C ${middle} ${start.y}, ${middle} ${end.y}, ${x2} ${end.y}`, labelX: middle, labelY: (start.y + end.y) / 2 - 7 };
}

function splitLabel(label: string): string[] {
  const lines: string[] = [];
  for (const word of label.split(/\s+/)) {
    const index = lines.length - 1;
    if (index < 0 || lines[index].length + word.length > 21) lines.push(word);
    else lines[index] += ` ${word}`;
  }
  return lines.slice(0, 3);
}
