import type { JSONContent } from "@tiptap/core";
import { apiRequest } from "../../shared/api/client";

const notesPath = "/me/notes";

export type NoteLesson = { kind: "curriculum" | "custom"; id: string; title: string; href: string | null };
export type CustomLesson = { id: string; title: string };
export type NoteFields = { title: string | null; date: string; lesson: NoteLesson | null; document: JSONContent };
export type NoteSummary = Omit<NoteFields, "document"> & { id: string; preview: string; version: number; updatedAt: string };
export type Note = NoteSummary & { document: JSONContent };
type NotesPage = { items: NoteSummary[]; nextPage: number | null };

export const notesKey = (userId: string) => ["notes", userId] as const;
export const noteKey = (userId: string, noteId: string) => [...notesKey(userId), "detail", noteId] as const;
export const customLessonsKey = (userId: string) => [...notesKey(userId), "custom-lessons"] as const;

export function loadNotes(page: number) {
  return apiRequest<NotesPage>(`${notesPath}?page=${page}`);
}

export function loadNote(noteId: string) {
  return apiRequest<Note>(`${notesPath}/${noteId}`);
}

export function saveNote(noteId: string, fields: NoteFields, version: number, saveId: string) {
  const lesson = fields.lesson && { kind: fields.lesson.kind, id: fields.lesson.id };
  return apiRequest<Note>(`${notesPath}/${noteId}`, {
    method: "PUT", body: JSON.stringify({ title: fields.title, date: fields.date, lesson, document: fields.document, version, saveId }),
  });
}

export function deleteNote(noteId: string, version: number) {
  return apiRequest(`${notesPath}/${noteId}`, { method: "DELETE", body: JSON.stringify({ version }) });
}

export function loadCustomLessons() {
  return apiRequest<CustomLesson[]>(`${notesPath}/custom-lessons`);
}

export function createCustomLesson(id: string, title: string) {
  return apiRequest<CustomLesson>(`${notesPath}/custom-lessons`, { method: "POST", body: JSON.stringify({ id, title }) });
}

export function localDate(now = new Date()) {
  return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, "0")}-${String(now.getDate()).padStart(2, "0")}`;
}

export function emptyNote(): NoteFields {
  return { title: null, date: localDate(), lesson: null, document: { type: "doc", content: [{ type: "paragraph" }] } };
}

export function notePreview(document: JSONContent): string {
  const text = (node: JSONContent): string => {
    if (node.type === "text") return node.text ?? "";
    if (node.type === "hardBreak") return " ";
    return (node.content ?? []).map(text).join(node.type === "paragraph" || node.type === "heading" ? "" : " ");
  };
  return text(document).replace(/\s+/g, " ").trim().slice(0, 160);
}
