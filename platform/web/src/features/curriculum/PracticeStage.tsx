import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { AlertTriangle, CheckCircle2, ChevronLeft, ChevronRight, RotateCcw, Target } from "lucide-react";
import { useState } from "react";
import { Link } from "react-router-dom";
import type { Lesson, PracticeAttempt, PracticeQuestion, PracticeQuestionSet } from "../../entities/curriculum";
import { apiErrorMessage, apiRequest } from "../../shared/api/client";

export function PracticeStage({ lesson, reviewSection }: { lesson: Lesson; reviewSection: (sectionId: string) => void }) {
  const client = useQueryClient();
  const key = ["practice", lesson.id];
  const [selectedAttempt, setSelectedAttempt] = useState<string>();
  const query = useQuery({
    queryKey: [...key, selectedAttempt],
    queryFn: () => apiRequest<PracticeQuestionSet>(`/lessons/${lesson.id}/questions${selectedAttempt ? `?attempt=${encodeURIComponent(selectedAttempt)}` : ""}`),
  });
  const [index, setIndex] = useState(0);
  const questions = query.data?.questions ?? [];
  const start = useMutation({
    mutationFn: (latest: boolean) => apiRequest<PracticeAttempt>(`/lessons/${lesson.id}/practice-attempts`, { method: "POST", body: JSON.stringify({ latest }) }),
    onSuccess: (attempt) => {
      setSelectedAttempt(attempt.id);
      setIndex(0);
      void client.invalidateQueries({ queryKey: key });
    },
  });
  const complete = useMutation({
    mutationFn: () => apiRequest<PracticeAttempt>(`/practice-attempts/${query.data!.attempt!.id}/complete`, { method: "POST" }),
    onSuccess: () => {
      void client.invalidateQueries({ queryKey: key });
      void client.invalidateQueries({ queryKey: ["lesson", lesson.track.slug, lesson.slug] });
      void client.invalidateQueries({ queryKey: ["track", lesson.track.slug] });
      void client.invalidateQueries({ queryKey: ["dashboard"] });
      void client.invalidateQueries({ queryKey: ["tracks"] });
    },
  });
  if (query.isPending) return <div className="training-body"><p>Loading the practice set…</p></div>;
  if (query.isError || !query.data) return <div className="training-body"><p className="error">The practice set could not be loaded.</p></div>;
  if (!query.data.attempt) return <PracticeIntroduction count={questions.length} exam={query.data.version >= 3} pending={start.isPending} error={start.error} start={() => start.mutate(true)} />;
  const attempt = query.data.attempt;
  const latestVersion = query.data.latestVersion;
  const switchAttempt = <div className="button-row">
    {latestVersion > attempt.questionSetVersion && <button type="button" className="button secondary" disabled={start.isPending} onClick={() => start.mutate(true)}>Open updated exam</button>}
    {query.data.otherInProgress.map((saved) => <button key={saved.id} type="button" className="button secondary" disabled={start.isPending} onClick={() => { setSelectedAttempt(saved.id); setIndex(0); }}>Resume saved attempt (version {saved.version})</button>)}
    {start.isError && <p role="alert">{apiErrorMessage(start.error, "The saved attempt could not be opened.")}</p>}
  </div>;
  if (attempt.status !== "in_progress") return <><AttemptResult lesson={lesson} attempt={attempt} retry={() => start.mutate(true)} pending={start.isPending} /><div className="training-body">{switchAttempt}</div></>;
  const question = questions[index];
  if (!question) return <div className="training-body"><p>This lesson has no practice questions yet.</p></div>;
  const allSubmitted = questions.filter((item) => item.required).every((item) => item.response?.submitted);

  return <div className="training-body practice-stage">
    {switchAttempt}
    <header className="practice-header"><div><span className="status-pill">{question.difficulty} · {typeLabel(question.type)}</span><h2>{question.title}</h2>{question.learningSectionKey && <button className="section-jump" type="button" onClick={() => reviewSection(question.learningSectionKey!)}>Review the related Learn section</button>}</div><strong>{index + 1} / {questions.length}</strong></header>
    <div className="practice-progress" aria-label={`${attempt.submitted} of ${attempt.total} required questions submitted`}><span style={{ width: `${(attempt.submitted / Math.max(1, attempt.total)) * 100}%` }} /></div>
    <QuestionCard key={`${attempt.id}:${question.id}`} attemptId={attempt.id} question={question} refresh={() => client.invalidateQueries({ queryKey: key })} />
    <nav className="practice-navigation" aria-label="Question navigation">
      <button className="button secondary" disabled={index === 0} onClick={() => setIndex((value) => value - 1)}><ChevronLeft size={17} /> Previous</button>
      <div className="question-dots">{questions.map((item, itemIndex) => <button aria-label={`Question ${itemIndex + 1}${item.response?.submitted ? ", submitted" : ""}`} className={`${itemIndex === index ? "active" : ""} ${item.response?.submitted ? "done" : ""}`} key={item.id} onClick={() => setIndex(itemIndex)}>{itemIndex + 1}</button>)}</div>
      {index < questions.length - 1 ? <button className="button secondary" onClick={() => setIndex((value) => value + 1)}>Next <ChevronRight size={17} /></button> : <button className="button" disabled={!allSubmitted || complete.isPending} onClick={() => complete.mutate()}><Target size={17} /> {complete.isPending ? "Scoring…" : "Complete set"}</button>}
    </nav>
    {complete.isError && <p className="error" role="alert">{apiErrorMessage(complete.error, "The practice set could not be completed.")}</p>}
  </div>;
}

function PracticeIntroduction({ count, exam, pending, error, start }: { count: number; exam: boolean; pending: boolean; error: unknown; start: () => void }) {
  if (exam) return <div className="training-body practice-intro"><h2>Lesson exam</h2><p>Read the code, predict its behavior, and explain how you would fix and test it. There are {count} questions. After you submit the full set, review the score for objective questions and worked answers for the written questions.</p><button className="button" disabled={pending} onClick={start}>{pending ? "Starting…" : "Start exam"}</button>{Boolean(error) && <p role="alert">{apiErrorMessage(error, "The exam could not be started.")}</p>}</div>;
  return <div className="training-body practice-intro"><span className="status-pill">Junior to Staff progression</span><h2>Practice the topic from fundamentals to production</h2><p>This set contains {count} focused questions: a short explanation, two objective checks, an artifact review, a feature design, and a production incident.</p><ul><li>Answers save as you work.</li><li>Submitted questions reveal a concise answer and reasoning immediately.</li><li>Submit every required question to complete the lesson. Your score is still saved as feedback.</li></ul><button className="button" disabled={pending} onClick={start}><Target size={17} /> {pending ? "Starting…" : "Start practice set"}</button>{Boolean(error) && <p className="error">{apiErrorMessage(error, "The practice set could not be started.")}</p>}</div>;
}

function QuestionCard({ attemptId, question, refresh }: { attemptId: string; question: PracticeQuestion; refresh: () => Promise<unknown> }) {
  const [text, setText] = useState(question.response?.value.text ?? "");
  const [selected, setSelected] = useState<string[]>(question.response?.value.selected ?? []);
  const responseMutation = useMutation({
    mutationFn: (submit: boolean) => apiRequest(`/practice-attempts/${attemptId}/responses/${question.id}`, { method: "PUT", body: JSON.stringify({ response: { text, selected }, submit }) }),
    onSuccess: () => void refresh(),
  });
  const submitted = question.response?.submitted ?? false;
  const toggle = (key: string) => setSelected((current) => question.type === "single_choice" ? [key] : current.includes(key) ? current.filter((item) => item !== key) : [...current, key]);
  const canSubmit = question.options.length ? selected.length > 0 : text.trim().length >= 10;
  return <article className="practice-question">
    {question.context && <aside className="question-context"><strong>Scenario</strong><p>{question.context}</p></aside>}
    <p className="practice-prompt">{question.prompt}</p>
    {question.artifact && <div className="question-artifact"><span>{question.artifact.kind}</span><pre dir="ltr"><code>{question.artifact.content}</code></pre></div>}
    {question.options.length > 0 ? <fieldset className="question-options" disabled={submitted}><legend>{question.type === "multiple_choice" ? "Select all that apply" : "Select one answer"}</legend>{question.options.map((option, optionIndex) => <label key={option.key}><input type={question.type === "multiple_choice" ? "checkbox" : "radio"} name={`question-${question.id}`} checked={selected.includes(option.key)} onChange={() => toggle(option.key)} /><span><b>{String.fromCharCode(65 + optionIndex)}</b>{option.text}</span></label>)}</fieldset> : <label className="written-response"><span>Your concise answer</span><textarea disabled={submitted} value={text} onChange={(event) => setText(event.target.value)} placeholder="State the guarantee, apply it to the scenario, and give verification evidence…" /></label>}
    {!submitted && <div className="answer-actions"><button className="button secondary" disabled={responseMutation.isPending || (!text.trim() && selected.length === 0)} onClick={() => responseMutation.mutate(false)}>Save draft</button><button className="button" disabled={responseMutation.isPending || !canSubmit} onClick={() => responseMutation.mutate(true)}>Submit answer</button></div>}
    {responseMutation.isError && <p className="error" role="alert">{apiErrorMessage(responseMutation.error, "The response could not be saved.")}</p>}
    {question.response?.feedback && <QuestionFeedback question={question} />}
  </article>;
}

function QuestionFeedback({ question }: { question: PracticeQuestion }) {
  const feedback = question.response!.feedback!;
  return <section className={`question-feedback ${feedback.score >= 70 ? "strong" : "develop"}`} tabIndex={-1}><header>{feedback.score >= 70 ? <CheckCircle2 /> : <AlertTriangle />}<div><span>Question score</span><h3>{feedback.score} / 100</h3></div></header><h4>Direct answer</h4><p>{feedback.answer.direct.replace(/^Select A and B:\s*/u, "")}</p><h4>Why</h4><p>{feedback.answer.reasoning}</p>{feedback.options.map((option) => <p className="option-reason" key={option.key}><strong>{String.fromCharCode(65 + question.options.findIndex((item) => item.key === option.key))} · {option.correct ? "Correct" : "Not correct"}</strong> {option.rationale}</p>)}{!!feedback.gaps.length && <><h4>Improve this answer</h4><ul>{feedback.gaps.map((gap) => <li key={gap}>{gap}</li>)}</ul></>}</section>;
}

function AttemptResult({ lesson, attempt, retry, pending }: { lesson: Lesson; attempt: PracticeAttempt; retry: () => void; pending: boolean }) {
  return <div className="training-body attempt-result"><span className="result-score passed">{attempt.score}</span><h2>{attempt.questionSetVersion >= 3 ? "Exam complete" : "Lesson complete"}</h2><p>{attempt.questionSetVersion >= 3 ? "This score covers the objective questions. Compare your written answers with the worked solutions." : "You submitted every required answer. Your score is saved as feedback and does not affect lesson completion."}</p><div className="button-row"><Link className="button" to={`/tracks/${lesson.track.slug}/lessons/${lesson.slug}/answers?version=${attempt.questionSetVersion}`}>Open full answer reference</Link><button className="button secondary" disabled={pending} onClick={retry}><RotateCcw size={17} /> Retry question set</button></div></div>;
}

function typeLabel(type: PracticeQuestion["type"]): string {
  return ({ short_answer: "Short answer", single_choice: "Single choice", multiple_choice: "Multiple select", artifact_analysis: "Code and artifact review", feature_design: "Feature design", production_incident: "Production incident" })[type];
}
