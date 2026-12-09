import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { CalendarDays, Check } from "lucide-react";
import { useEffect, useRef, useState, type PointerEvent } from "react";
import { Link } from "react-router-dom";
import { ApiError, apiErrorMessage } from "../../shared/api/client";
import { useOnlineStatus } from "../../shared/hooks/useOnlineStatus";
import { formatPlannerDay, PlannerCalendar } from "./PlannerCalendar";
import { loadPlanner, plannerKey, plannerWrite, type Task } from "./plannerApi";
import { TaskComposer } from "./TaskComposer";
import { TaskRow, type TaskChange } from "./TaskRow";
import "./planner.css";

type Drop = { date: string; beforeId?: string };
type Drag = { task: Task; startX: number; startY: number; x: number; y: number; active: boolean; drop?: Drop };

function dropAt(x: number, y: number): Drop | undefined {
  const target = document.elementFromPoint(x, y)?.closest<HTMLElement>("[data-drop-date]");
  const date = target?.dataset.dropDate;
  return date ? { date, beforeId: target.dataset.beforeId } : undefined;
}

export default function PlannerPage() {
  const [selection, go] = useState("");
  const month = selection.slice(0, 7);
  const [drag, setDrag] = useState<Drag>();
  const dragRef = useRef<Drag | undefined>(undefined);
  const dragging = Boolean(drag);
  const online = useOnlineStatus();
  const client = useQueryClient();
  const query = useQuery({
    queryKey: [...plannerKey, month], queryFn: () => loadPlanner(month),
    refetchInterval: online ? 15_000 : false,
  });
  const update = useMutation({
    mutationFn: (change: TaskChange | "overdue") => {
      if (change === "overdue") return plannerWrite("/move-overdue", "POST", {});
      const { task, remove, ...fields } = change;
      return plannerWrite(`/${task.id}`, remove ? "DELETE" : "PATCH", { version: task.version, ...fields });
    },
    onSuccess: async () => {
      await Promise.all([client.invalidateQueries({ queryKey: plannerKey }), client.invalidateQueries({ queryKey: ["project"] })]);
    },
    onError: (error) => {
      if (error instanceof ApiError && error.status === 409) void client.invalidateQueries({ queryKey: plannerKey });
    },
  });
  useEffect(() => {
    if (!dragging) return;
    let frame = 0;
    const scroll = () => {
      const current = dragRef.current;
      if (!current?.active) return;
      const fromBottom = window.innerHeight - current.y;
      const delta = fromBottom < 58 ? (58 - fromBottom) / 3 : current.y < 58 ? (current.y - 58) / 3 : 0;
      if (delta) {
        window.scrollBy(0, delta);
        const next = { ...current, drop: dropAt(current.x, current.y) };
        dragRef.current = next;
        setDrag(next);
      }
      frame = requestAnimationFrame(scroll);
    };
    const cancel = (event: KeyboardEvent) => {
      if (event.key === "Escape") {
        dragRef.current = undefined;
        setDrag(undefined);
      }
    };
    frame = requestAnimationFrame(scroll);
    window.addEventListener("keydown", cancel);
    return () => {
      cancelAnimationFrame(frame);
      window.removeEventListener("keydown", cancel);
    };
  }, [dragging]);
  if (query.isPending) return <p className="page-state">Loading your study plan…</p>;
  if (!query.data) return <div className="page-state"><p>Your study plan could not be loaded.</p><button className="button" onClick={() => void query.refetch()}>Try again</button></div>;

  const data = query.data;
  const date = selection || data.today;
  const overdue = data.tasks.filter((task) => task.date < data.today && !task.completedDate);
  const open = data.tasks.filter((task) => task.date === date && !task.completedDate);
  const done = data.tasks.filter((task) => task.completedDate === date && task.kind !== "lesson");
  const practice = data.practice.filter((result) => result.date === date);
  const doneCount = done.length + practice.length;
  const busy = !online || update.isPending;
  const moveWithin = (task: Task, offset: number) => {
    const index = open.findIndex((item) => item.id === task.id);
    const beforeId = open[index + (offset < 0 ? -1 : 2)]?.id ?? null;
    update.mutate({ task, date, beforeId });
  };
  const startDrag = (task: Task, event: PointerEvent<HTMLButtonElement>) => {
    if (busy || event.button !== 0 || !event.isPrimary) return;
    event.currentTarget.setPointerCapture(event.pointerId);
    dragRef.current = { task, startX: event.clientX, startY: event.clientY, x: event.clientX, y: event.clientY, active: false };
  };
  const moveDrag = (event: PointerEvent<HTMLButtonElement>) => {
    const current = dragRef.current;
    if (!current || (!current.active && Math.hypot(event.clientX - current.startX, event.clientY - current.startY) < 5)) return;
    const next = { ...current, active: true, x: event.clientX, y: event.clientY, drop: dropAt(event.clientX, event.clientY) };
    dragRef.current = next;
    setDrag(next);
  };
  const endDrag = (event?: PointerEvent<HTMLButtonElement>) => {
    const current = dragRef.current;
    const drop = event && current?.active ? dropAt(event.clientX, event.clientY) : undefined;
    if (current && drop && drop.beforeId !== current.task.id) update.mutate({ task: current.task, date: drop.date, beforeId: drop.beforeId ?? null });
    dragRef.current = undefined;
    setDrag(undefined);
  };
  const renderTask = (task: Task, index?: number) => <TaskRow key={task.id} task={task} disabled={busy}
    move={update.mutate} dragging={drag?.task.id === task.id} dropActive={drag?.drop?.beforeId === task.id}
    pointer={{ start: (event) => startDrag(task, event), move: moveDrag, end: endDrag }}
    up={index !== undefined && index > 0 ? () => moveWithin(task, -1) : undefined}
    down={index !== undefined && index < open.length - 1 ? () => moveWithin(task, 1) : undefined} />;

  return <div className="page planner-page">
    <header className="planner-heading"><div><h1>Study planner</h1><p>Schedule lessons and project steps, then see what you finished each day.</p></div>
      <button type="button" className="button secondary" onClick={() => go(data.today)}><CalendarDays size={18} /> Today</button>
    </header>
    <div aria-live="polite" className="planner-status">
      {!online && <p role="status">You’re offline. Connect to make changes.</p>}
      {update.isSuccess && <span className="planner-saved"><Check size={15} /> Plan updated</span>}
      {update.isError && <p className="error" role="alert">{update.error instanceof ApiError && update.error.status === 409
        ? "This task changed. The plan has refreshed. Review it and try again."
        : <>{apiErrorMessage(update.error, "Could not save the change.")} <button className="text-link" type="button" onClick={() => update.variables && update.mutate(update.variables)}>Retry</button></>}</p>}
    </div>
    <div className="planner-grid">
      <div className="planner-agenda">
        <section aria-labelledby="planner-date">
          <div className="planner-section-heading"><div><h2 id="planner-date">{date === data.today ? "Today" : formatPlannerDay(date)}</h2>{date === data.today && <p>{formatPlannerDay(date)}</p>}</div>
            <span className="planner-count">{open.length} planned · {doneCount} done</span></div>
          <TaskComposer date={date} disabled={!online} />
          {open.map((task, index) => renderTask(task, index))}
          <div className={drag?.drop?.date === date && !drag.drop.beforeId ? "planner-drop-end drop-active" : "planner-drop-end"} data-drop-date={date}>
            {!open.length ? "Nothing scheduled for this day." : drag ? "Drop at the end of this list" : ""}
          </div>
        </section>
        {date === data.today && overdue.length > 0 && <section aria-labelledby="planner-overdue">
          <div className="planner-section-heading"><div><h2 id="planner-overdue">Overdue</h2><p>Open tasks from earlier dates</p></div>
            <button type="button" className="button secondary" disabled={busy} onClick={() => update.mutate("overdue")}>Move all to today</button></div>
          {overdue.map((task) => renderTask(task))}
        </section>}
        <section aria-labelledby="planner-done"><h2 id="planner-done">Done</h2>
          {!doneCount && <p className="planner-empty">Finished tasks and passing practice appear here.</p>}
          {practice.map((result) => <article className="planner-task planner-finished" key={result.lessonId}>
            <Check size={19} aria-hidden="true" /><div className="planner-task-main"><Link to={result.href}>{result.title}</Link><small>Practice passed · {result.score}%</small></div>
          </article>)}
          {done.map((task) => renderTask(task))}
        </section>
      </div>
      <PlannerCalendar data={data} selected={date} drop={drag?.drop?.date} select={go} />
    </div>
    {drag && <div className="planner-drag-preview" aria-hidden="true" style={{ left: drag.x + 14, top: drag.y + 14 }}>{drag.task.title}</div>}
  </div>;
}
