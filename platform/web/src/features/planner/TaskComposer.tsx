import { useQuery } from "@tanstack/react-query";
import { Plus } from "lucide-react";
import { useRef, useState, type FormEvent } from "react";
import type { Track } from "../../entities/curriculum";
import { apiErrorMessage, apiRequest } from "../../shared/api/client";
import { useAddPlanTask } from "./plannerApi";

export function TaskComposer({ date, disabled }: { date: string; disabled: boolean }) {
  const [mode, setMode] = useState<"lesson" | "custom">();
  const [title, setTitle] = useState("");
  const [filter, setFilter] = useState("");
  const [lessonId, setLessonId] = useState("");
  const taskId = useRef<string | undefined>(undefined);
  const add = useAddPlanTask();
  const tracks = useQuery({ queryKey: ["tracks"], queryFn: () => apiRequest<Track[]>("/tracks"), enabled: mode === "lesson" });
  const terms = filter.toLowerCase().trim().split(/\s+/);
  const results = (tracks.data ?? []).flatMap((track) => track.lessons.map((lesson) => ({ ...lesson, track: track.title })))
    .filter((lesson) => terms.every((term) => `${lesson.title} ${lesson.track}`.toLowerCase().includes(term))).slice(0, 30);
  const submit = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    if (mode === "custom" && !title.trim()) return;
    if (mode === "lesson" && !lessonId) return;
    taskId.current ??= crypto.randomUUID();
    add.mutate(mode === "lesson" ? { kind: "lesson", lessonId, date } : { kind: "custom", id: taskId.current, title: title.trim(), date },
      { onSuccess: () => { setMode(undefined); setTitle(""); setFilter(""); setLessonId(""); taskId.current = undefined; } });
  };
  return <div className="planner-composer">
    <div className="button-row">
      <button className="button" type="button" disabled={disabled} aria-expanded={mode === "lesson"} onClick={() => setMode(mode === "lesson" ? undefined : "lesson")}><Plus size={17} /> Add lesson</button>
      <button className="button secondary" type="button" disabled={disabled} aria-expanded={mode === "custom"} onClick={() => setMode(mode === "custom" ? undefined : "custom")}><Plus size={17} /> Custom task</button>
    </div>
    {mode && <form className="planner-add-form" onSubmit={submit}>
      {mode === "custom" ? <label>Task title<input required maxLength={180} value={title} onChange={(event) => { setTitle(event.target.value); taskId.current = undefined; }} /></label>
        : <><label>Find a lesson<input value={filter} placeholder="Search by lesson or track" onChange={(event) => { setFilter(event.target.value); setLessonId(""); }} /></label>
          {tracks.isPending ? <p>Loading lessons…</p> : tracks.isError ? <button type="button" className="button secondary" onClick={() => void tracks.refetch()}>Reload lessons</button>
            : <label>Lesson<select required value={lessonId} onChange={(event) => setLessonId(event.target.value)}><option value="">{results.length ? "Choose a lesson" : "No matching lessons"}</option>
              {results.map((lesson) => <option key={lesson.id} value={lesson.id}>{lesson.title} · {lesson.track}</option>)}</select></label>}</>}
      <button type="submit" className="button secondary" disabled={disabled || add.isPending}>{add.isPending ? "Adding…" : "Add to this day"}</button>
    </form>}
    {add.isError && <p className="error" role="alert">{apiErrorMessage(add.error, "Could not add the task. Try again.")}</p>}
    {add.isSuccess && <span className="planner-saved" role="status">{add.data[0]?.date === date ? "Task scheduled" : "Lesson is already in your plan"}</span>}
  </div>;
}
