import type { ReactNode } from "react";

export function LessonDocumentSection({ id, label, title, children }: { id: string; label: string; title: string; children: ReactNode }) {
  return <section id={id} className="lesson-block"><span className="lesson-block-label">{label}</span><h3>{title}</h3>{children}</section>;
}

export function PracticeLinks({ slugs }: { slugs: string[] }) {
  if (!slugs.length) return null;
  return <div className="practice-links" aria-label="Related practice questions">{slugs.map((slug) => <span key={slug}>{slug.replaceAll("-", " ")}</span>)}</div>;
}
