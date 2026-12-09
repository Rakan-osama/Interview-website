import { useInfiniteQuery, useQuery, useQueryClient } from "@tanstack/react-query";
import { ArrowLeft, NotebookPen, Plus, Trash2 } from "lucide-react";
import { useCallback, useState } from "react";
import { Link, useBeforeUnload, useBlocker, useLocation, useNavigate, useParams } from "react-router-dom";
import { ApiError, apiErrorMessage } from "../../shared/api/client";
import { useCurrentUser } from "../auth/useCurrentUser";
import { newDraft, readDrafts, writeDraft, type NoteDraft } from "./noteDrafts";
import { NoteEditor } from "./NoteEditor";
import { NoteLessonPicker } from "./NoteLessonPicker";
import { deleteNote, loadNote, loadNotes, localDate, noteKey, notePreview, notesKey, type Note, type NoteFields, type NoteSummary } from "./notesApi";
import { useNoteAutosave } from "./useNoteAutosave";
import "./notes.css";

const uuid = /^[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}$/i;
const dateFormat = new Intl.DateTimeFormat(undefined, { dateStyle: "medium", timeZone: "UTC" });

export default function NotesPage() {
  const user = useCurrentUser().data;
  return user ? <NotesWorkspace key={user.id} userId={user.id} /> : null;
}

function NotesWorkspace({ userId }: { userId: string }) {
  const { noteId } = useParams();
  const location = useLocation();
  const navigate = useNavigate();
  const client = useQueryClient();
  const [drafts, setDrafts] = useState(() => readDrafts(userId));
  const [editorReset, setEditorReset] = useState(0);
  const [freshId, setFreshId] = useState<string>();
  const listKey = [...notesKey(userId), "list"];
  const list = useInfiniteQuery({
    queryKey: listKey, queryFn: ({ pageParam }) => loadNotes(pageParam),
    initialPageParam: 1, getNextPageParam: (lastPage) => lastPage.nextPage ?? undefined,
  });
  const draft = noteId ? drafts[noteId] : undefined;
  const detail = useQuery({
    queryKey: noteKey(userId, noteId ?? ""), queryFn: () => loadNote(noteId!),
    enabled: Boolean(noteId && noteId !== freshId && uuid.test(noteId)),
    retry: (count, error) => !(error instanceof ApiError && error.status === 404) && count < 1,
  });
  const missing = detail.error instanceof ApiError && detail.error.status === 404;

  const onDraft = useCallback((id: string, next: NoteDraft | null) => {
    setDrafts((previous) => {
      if (next) return { ...previous, [id]: next };
      if (!previous[id]) return previous;
      const updated = { ...previous };
      delete updated[id];
      return updated;
    });
    return writeDraft(userId, id, next);
  }, [userId]);

  const onSaved = useCallback((note: Note) => {
    const key = noteKey(userId, note.id);
    void client.cancelQueries({ queryKey: key, exact: true });
    client.setQueryData(key, note);
    void client.invalidateQueries({ queryKey: [...notesKey(userId), "list"] });
  }, [client, userId]);

  async function reopen(id: string) {
    try {
      const saved = await loadNote(id);
      onSaved(saved);
      onDraft(id, null);
      setEditorReset((value) => value + 1);
    } catch (error) {
      if (!(error instanceof ApiError) || error.status !== 404) throw error;
      onDraft(id, null);
      client.removeQueries({ queryKey: noteKey(userId, id), exact: true });
      void client.invalidateQueries({ queryKey: listKey });
      void navigate("/notes", { replace: true });
    }
  }

  async function remove(id: string, version: number) {
    if (version > 0) await deleteNote(id, version);
    onDraft(id, null);
    client.removeQueries({ queryKey: noteKey(userId, id), exact: true });
    void client.invalidateQueries({ queryKey: listKey });
    void navigate("/notes", { replace: true });
  }

  function copy(id: string, fields: NoteFields) {
    const copyId = crypto.randomUUID();
    const lesson = fields.lesson?.kind === "curriculum" && !fields.lesson.href ? null : fields.lesson;
    onDraft(copyId, newDraft({ ...fields, lesson }));
    onDraft(id, null);
    void navigate(`/notes/${copyId}`, { replace: true, state: { newNote: true } });
  }

  const rows = new Map(list.data?.pages.flatMap((page) => page.items).map((note) => [note.id, note]));
  for (const [id, local] of Object.entries(drafts)) {
    const { title, date, lesson, document } = local.fields;
    rows.set(id, { id, title, date, lesson, preview: notePreview(document), version: local.version, updatedAt: local.updatedAt });
  }
  const groups = new Map<string, NoteSummary[]>();
  for (const note of [...rows.values()].sort((a, b) => b.date.localeCompare(a.date) || b.updatedAt.localeCompare(a.updatedAt))) {
    const sameDay = groups.get(note.date);
    if (sameDay) sameDay.push(note);
    else groups.set(note.date, [note]);
  }
  const showEditor = noteId && (draft || detail.data || noteId === freshId || (missing && location.state?.newNote === true));

  function startNote() {
    const id = crypto.randomUUID();
    setFreshId(id);
    void navigate(`/notes/${id}`, { state: { newNote: true } });
  }

  return <section className={`page notes-page${noteId ? " has-note" : ""}`}>
    <header className="notes-header">
      <h1>Notes</h1>
      <button className="button" type="button" onClick={startNote}>
        <Plus size={18} aria-hidden="true" /> New note
      </button>
    </header>
    <div className="notes-layout">
      <nav className="notes-list" aria-label="Your notes">
        {list.isPending && rows.size === 0 && <p role="status">Loading notes…</p>}
        {list.isError && <p className="error">Could not load notes. <button className="note-action" type="button" onClick={() => void list.refetch()}>Retry</button></p>}
        {list.isSuccess && rows.size === 0 && <p className="muted">Your notes will appear here.</p>}
        {[...groups].map(([date, notes]) => <div className="note-date-group" key={date}>
          <h2><time dateTime={date}>{date === localDate() ? "Today" : dateFormat.format(new Date(`${date}T12:00:00Z`))}</time></h2>
          {notes.map((note) => <NoteListItem key={note.id} note={note} active={noteId === note.id} draft={Boolean(drafts[note.id])} />)}
        </div>)}
        {list.hasNextPage && <button className="button secondary" type="button" disabled={list.isFetchingNextPage} onClick={() => void list.fetchNextPage()}>
          {list.isFetchingNextPage ? "Loading…" : "Load more"}
        </button>}
      </nav>
      <div className="notes-main">
        {noteId && <Link className="note-back text-link" to="/notes"><ArrowLeft size={16} aria-hidden="true" /> All notes</Link>}
        {showEditor ? <OpenNote key={`${noteId}:${editorReset}`} userId={userId} id={noteId} note={detail.data} initialDraft={draft}
          onDraft={onDraft} onSaved={onSaved} reopen={reopen} copy={copy} remove={remove} /> :
          noteId ? <div className="notes-empty">
            {missing || !uuid.test(noteId) ? <p>This note is unavailable.</p> : detail.isError ? <>
              <p>Could not open the note.</p><button className="button secondary" type="button" onClick={() => void detail.refetch()}>Retry</button>
            </> : <p role="status">Opening note…</p>}
          </div> : <div className="notes-empty notes-welcome">
            <NotebookPen size={30} aria-hidden="true" />
            <p>{rows.size ? "Select a note or start a new one." : "Start a note to capture what you learned today."}</p>
          </div>}
      </div>
    </div>
  </section>;
}

function NoteListItem({ note, active, draft }: { note: NoteSummary; active: boolean; draft: boolean }) {
  return <Link className="note-list-item" to={`/notes/${note.id}`} aria-current={active ? "page" : undefined}>
    <strong dir="auto">{note.title?.trim() || "Untitled note"}</strong>
    {note.preview && <span dir="auto">{note.preview}</span>}
    <div>
      {note.lesson && <small dir="auto">{note.lesson.title}</small>}
      {draft && <small>Draft</small>}
    </div>
  </Link>;
}

type OpenNoteProps = {
  userId: string; id: string; note?: Note; initialDraft?: NoteDraft;
  onDraft: (id: string, draft: NoteDraft | null) => boolean;
  onSaved: (note: Note) => void;
  reopen: (id: string) => Promise<void>;
  remove: (id: string, version: number) => Promise<void>;
  copy: (id: string, fields: NoteFields) => void;
};

function OpenNote({ userId, id, note, initialDraft, onDraft, onSaved, reopen, remove, copy }: OpenNoteProps) {
  const { draft, status, error, storageFailed, edit, save } = useNoteAutosave({ noteId: id, initialNote: note, initialDraft, onDraft, onSaved });
  const [working, setWorking] = useState(false);
  const [actionError, setActionError] = useState("");
  const blocker = useBlocker(storageFailed);
  useBeforeUnload(useCallback((event) => {
    if (storageFailed) { event.preventDefault(); event.returnValue = ""; }
  }, [storageFailed]));

  async function run(action: () => Promise<void>, fallback: string) {
    setWorking(true);
    setActionError("");
    try { await action(); }
    catch (failure) {
      setActionError(apiErrorMessage(failure, failure instanceof ApiError && failure.status === 409
        ? "This note changed in another tab. Reopen it and try again." : fallback));
    } finally { setWorking(false); }
  }

  const deleteCurrent = () => {
    if (window.confirm("Delete this note?")) void run(() => remove(id, draft.version), "Could not delete the note. Try again.");
  };
  const { title, date, lesson, document } = draft.fields;

  return <article className="note-card" aria-label="Edit note">
    <div inert={working}>
      <div className="note-heading">
        <input className="note-title" aria-label="Note title (optional)" placeholder="Untitled note" dir="auto" maxLength={180}
          value={title ?? ""} onChange={(event) => edit({ title: event.target.value || null })} />
        {draft.version > 0 && <button className="note-icon-button" type="button" aria-label="Delete note" title="Delete note" disabled={status !== "saved"}
          onClick={deleteCurrent}><Trash2 size={18} aria-hidden="true" /></button>}
      </div>
      <div className="note-metadata">
        <label>Learning date <input type="date" value={date} min="1000-01-01" max="9999-12-31" onChange={(event) => {
          if (event.target.validity.valid && event.target.value) edit({ date: event.target.value });
        }} /></label>
        <NoteLessonPicker userId={userId} lesson={lesson} onChange={(next) => edit({ lesson: next })} />
      </div>
      <div className="note-save" role="status" aria-live="polite">
        {status === "saved" ? "Saved" : status === "waiting" || status === "saving" ? "Saving…" :
          status === "conflict" ? "This note changed in another tab or device." : status === "error" ? error : null}
      </div>
      {status === "error" && <button className="note-action" type="button" onClick={() => void save()}>Retry save</button>}
      {status === "conflict" && <div className="note-recovery">
        <button className="button secondary" type="button" onClick={() => void run(() => reopen(id), "Could not reopen the saved note.")}>Reopen saved version</button>
        <button className="button secondary" type="button" onClick={() => copy(id, draft.fields)}>Keep edits as a copy</button>
      </div>}
      {actionError && <div className="note-recovery"><span className="error" role="alert">{actionError}</span>
        {status === "saved" && <button className="note-action" type="button" onClick={() => void run(() => reopen(id), "Could not reopen the saved note.")}>Reopen note</button>}
      </div>}
      <NoteEditor initial={document} onChange={(next) => edit({ document: next })} />
    </div>
    {storageFailed && <p className="error" role="alert">Browser storage is unavailable. Keep this note open until it saves.</p>}
    {blocker.state === "blocked" && <div className="note-recovery" role="alert">
      <span>Leave this note and discard pending edits?</span>
      <button type="button" className="button secondary" onClick={() => blocker.reset()}>Stay</button>
      <button type="button" className="button secondary" onClick={() => blocker.proceed()}>Leave</button>
    </div>}
  </article>;
}
