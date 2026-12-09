import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { Link2, X } from "lucide-react";
import { useRef, useState, type FormEvent } from "react";
import { Link } from "react-router-dom";
import type { Track } from "../../entities/curriculum";
import { apiErrorMessage, apiRequest } from "../../shared/api/client";
import { createCustomLesson, customLessonsKey, loadCustomLessons, type NoteLesson } from "./notesApi";

type PickerMode = "curriculum" | "custom";

export function NoteLessonPicker({ userId, lesson, onChange }: { userId: string; lesson: NoteLesson | null; onChange: (lesson: NoteLesson | null) => void }) {
  const [mode, setMode] = useState<PickerMode | null>(null);
  const [search, setSearch] = useState("");
  const [title, setTitle] = useState("");
  const createId = useRef<string | null>(null);
  const client = useQueryClient();
  const tracks = useQuery({ queryKey: ["tracks"], queryFn: () => apiRequest<Track[]>("/tracks"), enabled: mode === "curriculum" });
  const custom = useQuery({ queryKey: customLessonsKey(userId), queryFn: loadCustomLessons, enabled: mode === "custom" });
  const create = useMutation({
    mutationFn: ({ id, title }: { id: string; title: string }) => createCustomLesson(id, title),
    onSuccess: (created) => {
      choose({ kind: "custom", ...created, href: null });
      createId.current = null;
      setTitle("");
      void client.invalidateQueries({ queryKey: customLessonsKey(userId) });
    },
  });

  function choose(next: NoteLesson) {
    onChange(next);
    setMode(null);
    setSearch("");
  }

  function createLesson(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const name = title.trim();
    if (!name || create.isPending) return;
    createId.current ??= crypto.randomUUID();
    create.mutate({ id: createId.current, title: name });
  }

  const terms = search.toLowerCase().trim().split(/\s+/);
  const matchingLessons = (tracks.data ?? []).flatMap((track) => track.lessons.map(({ id, slug, title }) => ({
    id, title, track: track.title, href: `/tracks/${track.slug}/lessons/${slug}`,
  }))).filter((item) => terms.every((term) => `${item.title} ${item.track}`.toLowerCase().includes(term))).slice(0, 30);

  return <div className="note-lesson">
    <div className="note-lesson-summary">
      <Link2 size={17} aria-hidden="true" />
      {lesson && <>
        {lesson.href ? <Link className="text-link" to={lesson.href}>{lesson.title}</Link> : <span dir="auto">{lesson.title}</span>}
        <small>{lesson.kind === "custom" ? "Custom lesson" : !lesson.href ? "Retired lesson" : null}</small>
      </>}
      <button className="note-action" type="button" disabled={create.isPending} aria-expanded={mode !== null}
        onClick={() => setMode(mode ? null : lesson?.kind ?? "curriculum")}>
        {lesson ? "Change lesson" : "Link a lesson"}
      </button>
      {lesson && <button type="button" className="note-icon-button" aria-label="Clear lesson link" title="Clear lesson link" disabled={create.isPending}
        onClick={() => { onChange(null); setMode(null); }}><X size={17} aria-hidden="true" /></button>}
    </div>
    {mode && <div className="note-lesson-picker">
      <div className="note-lesson-modes" role="group" aria-label="Lesson source">
        <button type="button" aria-pressed={mode === "curriculum"} disabled={create.isPending} onClick={() => setMode("curriculum")}>Curriculum</button>
        <button type="button" aria-pressed={mode === "custom"} onClick={() => setMode("custom")}>Custom lessons</button>
      </div>
      {mode === "curriculum" ? <>
        <label>Find a lesson <input type="search" value={search} onChange={(event) => setSearch(event.target.value)} placeholder="Lesson or track title" /></label>
        {tracks.isPending ? <p role="status">Loading curriculum…</p> : tracks.isError ?
          <button className="note-action" type="button" onClick={() => void tracks.refetch()}>Retry loading curriculum</button> :
          <label>Curriculum lesson <select value="" onChange={(event) => {
            const selected = matchingLessons.find((item) => item.id === event.target.value);
            if (selected) choose({ kind: "curriculum", id: selected.id, title: selected.title, href: selected.href });
          }}><option value="">{matchingLessons.length ? "Choose a lesson" : "No matching lessons"}</option>
            {matchingLessons.map((item) => <option key={item.id} value={item.id}>{item.title} · {item.track}</option>)}
          </select></label>}
      </> : <>
        {custom.isPending ? <p role="status">Loading custom lessons…</p> : custom.isError ?
          <button className="note-action" type="button" onClick={() => void custom.refetch()}>Retry loading custom lessons</button> :
          Boolean(custom.data?.length) && <label>Existing custom lesson <select value="" disabled={create.isPending} onChange={(event) => {
            const selected = custom.data?.find((item) => item.id === event.target.value);
            if (selected) choose({ kind: "custom", ...selected, href: null });
          }}><option value="">Choose a custom lesson</option>
            {custom.data?.map((item) => <option key={item.id} value={item.id}>{item.title}</option>)}
          </select></label>}
        <form className="note-custom-form" onSubmit={createLesson}>
          <label>New custom lesson <input value={title} maxLength={180} placeholder="Lesson title" disabled={create.isPending} onChange={(event) => {
            setTitle(event.target.value);
            createId.current = null;
          }} /></label>
          <button className="button secondary" type="submit" disabled={!title.trim() || create.isPending}>{create.isPending ? "Creating…" : "Create and link"}</button>
        </form>
        {create.isError && <p className="error" role="alert">{apiErrorMessage(create.error, "Could not create the custom lesson. Try again.")}</p>}
      </>}
    </div>}
  </div>;
}
