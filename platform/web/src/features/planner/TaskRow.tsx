import { ArrowDown, ArrowUp, Check, GripVertical, X } from "lucide-react";
import { useState, type PointerEvent } from "react";
import { Link } from "react-router-dom";
import { formatPlannerDay } from "./PlannerCalendar";
import type { Task } from "./plannerApi";

export type TaskChange = { task: Task; date?: string; beforeId?: string | null; done?: boolean; title?: string; remove?: boolean };
const kindLabel = { lesson: "Lesson", project: "Project step", custom: "Custom task" };

export function TaskRow({ task, disabled, move, pointer, up, down, dragging, dropActive }: {
  task: Task; disabled: boolean; move: (change: TaskChange) => void; up?: () => void; down?: () => void;
  dragging: boolean; dropActive: boolean;
  pointer: { start: (event: PointerEvent<HTMLButtonElement>) => void; move: (event: PointerEvent<HTMLButtonElement>) => void; end: (event?: PointerEvent<HTMLButtonElement>) => void };
}) {
  const [panel, setPanel] = useState<"date" | "title" | "remove">();
  const finished = Boolean(task.completedDate);
  return <article className={`planner-task${finished ? " planner-finished" : ""}${dragging ? " is-dragged" : ""}${dropActive ? " drop-active" : ""}`}
    data-drop-date={finished ? undefined : task.date} data-before-id={finished ? undefined : task.id}>
    {!finished ? <button type="button" tabIndex={-1} className="planner-grip" aria-label={`Drag ${task.title}`} disabled={disabled}
      onPointerDown={pointer.start} onPointerMove={pointer.move} onPointerUp={pointer.end}
      onPointerCancel={() => pointer.end()} onLostPointerCapture={() => pointer.end()}><GripVertical size={19} /></button>
      : <Check size={19} aria-hidden="true" />}
    <div className="planner-task-main">
      {task.href ? <Link to={task.href}>{task.title}</Link> : <strong>{task.title}</strong>}
      <small>{task.archivedLesson ? "Archived lesson" : kindLabel[task.kind]}{!finished ? ` · ${formatPlannerDay(task.date)}` : ""}</small>
      <div className="planner-task-actions">
        {task.kind !== "lesson" && <button type="button" disabled={disabled} onClick={() => move({ task, done: !finished })}>{finished ? "Reopen" : "Mark done"}</button>}
        {!finished && <button type="button" aria-expanded={panel === "date"} disabled={disabled} onClick={() => setPanel(panel === "date" ? undefined : "date")}>Move to date</button>}
        {task.kind === "custom" && <button type="button" aria-expanded={panel === "title"} disabled={disabled} onClick={() => setPanel(panel === "title" ? undefined : "title")}>Rename</button>}
        {!finished && <button type="button" aria-expanded={panel === "remove"} disabled={disabled} onClick={() => setPanel(panel === "remove" ? undefined : "remove")}>Remove</button>}
      </div>
      {panel && <form className="planner-task-form" key={panel} onSubmit={(event) => {
        event.preventDefault();
        const value = String(new FormData(event.currentTarget).get("value") ?? "").trim();
        if (panel !== "remove" && !value) return;
        move({ task, ...(panel === "date" ? { date: value } : panel === "title" ? { title: value } : { remove: true }) });
        setPanel(undefined);
      }}>
        {panel === "date" && <label>New date<input name="value" type="date" defaultValue={task.date} required /></label>}
        {panel === "title" && <label>Task title<input name="value" defaultValue={task.title} maxLength={180} required /></label>}
        <button className="button secondary" type="submit" disabled={disabled}>{panel === "remove" ? "Remove task" : "Save"}</button>
        <button className="planner-icon-button" type="button" onClick={() => setPanel(undefined)} aria-label="Cancel"><X size={17} /></button>
      </form>}
    </div>
    {(up || down) && <div className="planner-reorder">
      <button type="button" disabled={disabled || !up} onClick={up} aria-label={`Move ${task.title} up`}><ArrowUp size={16} /></button>
      <button type="button" disabled={disabled || !down} onClick={down} aria-label={`Move ${task.title} down`}><ArrowDown size={16} /></button>
    </div>}
  </article>;
}
