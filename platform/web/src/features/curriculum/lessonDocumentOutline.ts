import type { LessonLearningContent } from "../../entities/curriculum";

export type LessonDocumentSection = { id: string; label: string };

export function buildLessonDocumentOutline(
  content: LessonLearningContent,
  options: { hasVisuals: boolean; hasConcepts: boolean },
): LessonDocumentSection[] {
  return [
    { id: "overview", label: "In one minute" },
    { id: "focus", label: "What you must understand" },
    ...content.sections.map(({ id, title }) => ({ id, label: title })),
    ...(content.artifacts.length ? [{ id: "artifact", label: "Worked artifact" }] : []),
    ...(content.quickChecks.length ? [{ id: "checks", label: "Check your understanding" }] : []),
    ...(content.deepDives.length ? [{ id: "deep-dive", label: "Staff-level deep dive" }] : []),
    ...(options.hasVisuals ? [{ id: "visuals", label: "Technical visual" }] : []),
    ...(content.glossary.length ? [{ id: "glossary", label: "Key terms" }] : []),
    { id: "practice", label: "Practice map" },
    ...(options.hasConcepts ? [{ id: "related-concepts", label: "Related library references" }] : []),
    { id: "sources", label: "Sources" },
  ];
}
