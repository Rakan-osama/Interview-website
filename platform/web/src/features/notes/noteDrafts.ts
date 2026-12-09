import type { NoteFields } from "./notesApi";

type PendingSave = { fields: NoteFields; version: number; revision: number; saveId: string };
export type NoteDraft = {
  fields: NoteFields; version: number; revision: number; pending: PendingSave | null; updatedAt: string;
};

const prefix = (userId: string) => `learning-notes:${userId}:`;

export function newDraft(fields: NoteFields, version = 0, updatedAt = new Date().toISOString()): NoteDraft {
  return { fields, version, revision: 0, pending: null, updatedAt };
}

export function readDrafts(userId: string): Record<string, NoteDraft> {
  const drafts: Record<string, NoteDraft> = {};
  try {
    const accountPrefix = prefix(userId);
    for (let index = 0; index < sessionStorage.length; index++) {
      const key = sessionStorage.key(index);
      if (!key?.startsWith(accountPrefix)) continue;
      const raw = sessionStorage.getItem(key);
      if (raw) drafts[key.slice(accountPrefix.length)] = JSON.parse(raw) as NoteDraft;
    }
  } catch {
    return drafts;
  }
  return drafts;
}

export function writeDraft(userId: string, noteId: string, draft: NoteDraft | null): boolean {
  const key = `${prefix(userId)}${noteId}`;
  try {
    if (draft) sessionStorage.setItem(key, JSON.stringify(draft));
    else sessionStorage.removeItem(key);
    return true;
  } catch {
    return false;
  }
}
