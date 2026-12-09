import { useCallback, useEffect, useRef, useState } from "react";
import { ApiError, apiErrorMessage, validationErrors } from "../../shared/api/client";
import { newDraft, type NoteDraft } from "./noteDrafts";
import { emptyNote, notePreview, saveNote, type Note, type NoteFields } from "./notesApi";

export type SaveStatus = "idle" | "waiting" | "saving" | "saved" | "error" | "conflict";

type Options = {
  noteId: string;
  initialNote?: Note;
  initialDraft?: NoteDraft;
  onDraft: (id: string, draft: NoteDraft | null) => boolean;
  onSaved: (note: Note) => void;
};

function isMeaningful(fields: NoteFields) {
  return Boolean(fields.title?.trim() || fields.lesson || notePreview(fields.document)
    || fields.document.content?.some((block) => block.type !== "paragraph" && block.type !== "heading"));
}

export function useNoteAutosave({ noteId, initialNote, initialDraft, onDraft, onSaved }: Options) {
  const [draft, setDraft] = useState(() => {
    const { title, date, lesson, document } = initialNote ?? emptyNote();
    return initialDraft ?? newDraft({ title, date, lesson, document }, initialNote?.version, initialNote?.updatedAt);
  });
  const [status, setStatus] = useState<SaveStatus>(initialDraft ? "waiting" : initialNote ? "saved" : "idle");
  const [error, setError] = useState("");
  const [storageFailed, setStorageFailed] = useState(false);
  const latest = useRef(draft);
  const mounted = useRef(false);
  const saving = useRef(false);
  const onlineRetry = useRef(false);

  useEffect(() => {
    mounted.current = true;
    return () => { mounted.current = false; };
  }, []);

  const update = useCallback((next: NoteDraft, dirty: boolean) => {
    latest.current = next;
    setDraft(next);
    setStorageFailed(!onDraft(noteId, dirty ? next : null) && dirty);
  }, [noteId, onDraft]);

  const edit = (changes: Partial<NoteFields>) => {
    const previous = latest.current;
    const fields = { ...previous.fields, ...changes };
    const dirty = previous.version > 0 || previous.pending !== null || isMeaningful(fields);
    update({ ...previous, fields, revision: previous.revision + 1, updatedAt: new Date().toISOString() }, dirty);
    if (!saving.current && status !== "conflict") setStatus(dirty ? "waiting" : "idle");
  };

  const save = useCallback(async () => {
    if (saving.current) return;
    const current = latest.current;
    const request = current.pending ?? {
      fields: current.fields, version: current.version, revision: current.revision, saveId: crypto.randomUUID(),
    };
    saving.current = true;
    onlineRetry.current = false;
    update({ ...current, pending: request }, true);
    setStatus("saving");
    setError("");

    try {
      const saved = await saveNote(noteId, request.fields, request.version, request.saveId);
      if (!mounted.current) return;
      const newest = latest.current;
      const needsSave = newest.revision !== request.revision;
      update({ ...newest, version: saved.version, pending: null }, needsSave);
      onSaved(saved);
      setStatus(needsSave ? "waiting" : "saved");
    } catch (failure) {
      if (!mounted.current) return;
      const statusCode = failure instanceof ApiError ? failure.status : null;
      const conflict = statusCode === 409;
      if (statusCode === 422) {
        const newest = latest.current;
        update({ ...newest, pending: null }, true);
        if (newest.revision !== request.revision) {
          setStatus("waiting");
          return;
        }
      }
      onlineRetry.current = statusCode === null;
      setError(Object.values(validationErrors(failure))[0]?.[0]
        ?? apiErrorMessage(failure, "Could not save the note. Your edits are still here."));
      setStatus(conflict ? "conflict" : "error");
    } finally {
      saving.current = false;
    }
  }, [noteId, onSaved, update]);

  useEffect(() => {
    if (status !== "waiting") return;
    const timer = window.setTimeout(() => { void save(); }, 700);
    return () => window.clearTimeout(timer);
  }, [draft.revision, save, status]);

  useEffect(() => {
    if (status !== "error") return;
    const reconnect = () => { if (onlineRetry.current) void save(); };
    window.addEventListener("online", reconnect);
    return () => window.removeEventListener("online", reconnect);
  }, [save, status]);

  return { draft, status, error, storageFailed, edit, save };
}
