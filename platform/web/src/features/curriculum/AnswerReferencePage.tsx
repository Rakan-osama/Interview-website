import { useQuery } from "@tanstack/react-query";
import { CodeExampleBlock } from "./PhpEditor";
import { BookOpen, CheckCircle2, ExternalLink } from "lucide-react";
import { Link, Navigate, useLocation, useParams, useSearchParams } from "react-router-dom";
import type { LearningSource, Lesson } from "../../entities/curriculum";
import { ApiError, apiRequest } from "../../shared/api/client";

type Reference = { version: number; lesson: { id: string; title: string }; sources: LearningSource[]; questions: Array<{ id: string; type: string; difficulty: string; title: string; prompt: string; context: string | null; artifact: { kind: string; language: string; content: string } | null; answer: { direct: string; reasoning: string; detailed: string; commonMistake: string; code?: string; followUp?: string; guidance?: string }; options: Array<{ key: string; text: string; correct: boolean; rationale: string }> }> };
export default function AnswerReferencePage() {
  const { trackSlug = "", lessonSlug = "" } = useParams();
  const { search: queryString, hash } = useLocation();
  const [search] = useSearchParams();
  const version = search.get("version");
  const history = search.get("history") === "1";
  const lesson = useQuery({ queryKey: ["lesson", trackSlug, lessonSlug, history], queryFn: () => apiRequest<Lesson>(`/tracks/${trackSlug}/lessons/${lessonSlug}${history ? "?history=1" : ""}`) });
  const reference = useQuery({ queryKey: ["answers", lesson.data?.id, version], queryFn: () => apiRequest<Reference>(`/lessons/${lesson.data!.id}/answers${version ? `?version=${encodeURIComponent(version)}` : ""}`), enabled: Boolean(lesson.data?.id), retry: false });
  if (lesson.data?.canonicalPath && lesson.data.canonicalPath !== `/tracks/${trackSlug}/lessons/${lessonSlug}`) {
    return <Navigate to={`${lesson.data.canonicalPath}/answers${queryString}${hash}`} replace />;
  }
  if (lesson.isError) return <div className="page-state error">The lesson could not be found.</div>;
  if (lesson.isPending || reference.isPending) return <div className="page-state">Loading the answer reference…</div>;
  if (reference.error instanceof ApiError && reference.error.status === 403) return <div className="page answer-locked"><BookOpen /><h1>Complete one full practice set first</h1><p>Submit all required questions in this set to unlock its worked answers.</p><Link className="button" to={`/tracks/${trackSlug}/lessons/${lessonSlug}`}>Return to practice</Link></div>;
  if (!reference.data) return <div className="page-state error">The answer reference could not be loaded.</div>;
  return <main className="page answer-reference"><Link className="back-link" to={`/tracks/${trackSlug}/lessons/${lessonSlug}`}>Back to lesson</Link><header><span className="eyebrow">Complete topic reference</span><h1>{reference.data.lesson.title}</h1><p>Concise answers first, followed by reasoning, deeper solutions, common mistakes, and source material.</p></header>{reference.data.questions.map((question, index) => <article key={question.id}><div className="reference-question-meta"><span>{String(index + 1).padStart(2, "0")}</span><b>{question.difficulty} · {question.type.replaceAll("_", " ")}</b></div><h2>{question.title}</h2><p className="question-text">{question.prompt}</p>{question.context && <p><strong>Scenario:</strong> {question.context}</p>}{question.artifact && <CodeExampleBlock code={question.artifact.content} language={question.artifact.language} label="Question code" />}{reference.data.version >= 3 ? <section><h3>Worked answer</h3>
        <p>{question.answer.direct}</p>
        {question.answer.reasoning !== question.answer.direct && <p>{question.answer.reasoning}</p>}
        {!question.options.length && question.answer.detailed !== question.answer.reasoning && <p>{question.answer.detailed}</p>}
        {question.answer.followUp && <><aside><strong>Common mistake</strong><p>{question.answer.commonMistake}</p></aside>
          <details><summary>{question.answer.followUp}</summary><p>{question.answer.guidance}</p></details></>}{question.answer.code && <CodeExampleBlock code={question.answer.code} language="php" label="Worked solution" />}</section> : <><section><h3>Short answer</h3><p>{question.answer.direct}</p></section><section><h3><CheckCircle2 /> Why this is correct</h3><p>{question.answer.reasoning}</p></section></>}{question.options.map((option) => <p className={`reference-option ${option.correct ? "correct" : "incorrect"}`} key={option.key}><strong>{reference.data.version < 3 ? `${option.key} · ` : ""}{option.correct ? "Correct" : "Incorrect"}</strong>{option.text}<small>{option.rationale}</small></p>)}{reference.data.version < 3 && <><details><summary>Full canonical answer</summary><p>{question.answer.detailed}</p></details><aside><strong>Common mistake</strong><p>{question.answer.commonMistake}</p></aside></>}</article>)}<section className="reference-sources"><h2>Primary sources</h2>{reference.data.sources.map((source) => <a href={source.url} target="_blank" rel="noreferrer" key={source.url}><BookOpen /><span><b>{source.title}</b><small>{source.publisher} · {source.sectionLocator}</small></span><ExternalLink /></a>)}</section></main>;
}
