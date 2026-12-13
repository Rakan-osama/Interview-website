import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { AlertTriangle, CheckCircle2, ChevronLeft, ChevronRight, RotateCcw, Target } from "lucide-react";
import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import type { Lesson, PracticeAttempt, PracticeQuestion, PracticeQuestionSet } from "../../entities/curriculum";
import { apiErrorMessage, apiRequest } from "../../shared/api/client";
import { CodeExampleBlock } from "./PhpEditor";
import { PhpWorkspace } from "./PhpWorkspace";
import { ExerciseHint } from "./GuidedPhpLesson";
import { plannerKey } from "../planner/plannerApi";

export function PracticeStage({ lesson, reviewSection, initialAttempt }: { lesson: Lesson; reviewSection: (sectionId: string) => void; initialAttempt?: string }) {
  const client = useQueryClient();
  const key = ["practice", lesson.id];
  const [selectedAttempt, setSelectedAttempt] = useState(initialAttempt);
  const query = useQuery({
    queryKey: [...key, selectedAttempt],
    queryFn: () => apiRequest<PracticeQuestionSet>(`/lessons/${lesson.id}/questions${selectedAttempt ? `?attempt=${encodeURIComponent(selectedAttempt)}` : ""}`),
    refetchInterval: ({ state }) => state.data?.attempt?.gradingPending || state.data?.questions.some((question) => question.response?.feedback?.state === "pending") ? 2000 : false,
  });
  const [index, setIndex] = useState(0);
  const plannerOutcome = query.data?.attempt?.plannerOutcome;
  useEffect(() => {
    if (plannerOutcome === "passed") void client.invalidateQueries({ queryKey: plannerKey });
  }, [client, plannerOutcome, query.data?.attempt?.id]);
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
      void client.invalidateQueries({ queryKey: plannerKey });
    },
  });
  if (query.isPending) return <div className="training-body"><p>Loading the practice set…</p></div>;
  if (query.isError || !query.data) return <div className="training-body"><p className="error">The practice set could not be loaded.</p></div>;
  const attempt = query.data.attempt;
  const latestVersion = query.data.latestVersion;
  const switchAttempt = <div className="button-row">
    {attempt && !lesson.archive && (latestVersion > attempt.questionSetVersion || query.data.latestFeedbackMode !== attempt.feedbackMode) && <button type="button" className="button secondary" disabled={start.isPending} onClick={() => start.mutate(true)}>Open updated question set</button>}
    {query.data.otherInProgress.map((saved) => <button key={saved.id} type="button" className="button secondary" disabled={start.isPending} onClick={() => { setSelectedAttempt(saved.id); setIndex(0); }}>Resume saved attempt (version {saved.version})</button>)}
    {query.data.recentResults.length > 0 && <label>
      <span>Previous results</span>{" "}
      <select value="" onChange={(event) => { setSelectedAttempt(event.target.value || undefined); setIndex(0); }}>
        <option value="">Choose an attempt</option>
        {query.data.recentResults.map((saved) => <option key={saved.id} value={saved.id}>{new Date(saved.completedAt).toLocaleString()} · version {saved.version}</option>)}
      </select>
    </label>}
    {start.isError && <p role="alert">{apiErrorMessage(start.error, "The saved attempt could not be opened.")}</p>}
  </div>;
  if (!attempt) return <>
    <PracticeIntroduction version={latestVersion} count={questions.length} exam={query.data.feedbackMode === "sealed"} pending={start.isPending} error={start.error} start={() => start.mutate(true)} />
    {(query.data.otherInProgress.length > 0 || query.data.recentResults.length > 0) &&
      <section className="training-body"><h3>Previous attempts</h3><p>New practice uses version {latestVersion}. Your saved work keeps its original questions.</p>{switchAttempt}</section>}
  </>;
  if (attempt.status !== "in_progress") return <><AttemptResult lesson={lesson} attempt={attempt} questions={questions} retry={() => start.mutate(true)} pending={start.isPending} /><div className="training-body">{switchAttempt}</div></>;
  const question = questions[index];
  if (!question) return <div className="training-body"><p>This lesson has no practice questions yet.</p></div>;
  const allSubmitted = questions.filter((item) => item.required).every((item) => item.response?.submitted);

  return <div className="training-body practice-stage">
    {switchAttempt}
    <header className="practice-header"><div><span className="status-pill">{question.difficulty} · {question.artifact?.kind === "php-practice" ? "PHP coding" : typeLabel(question.type)}</span><h2>{question.title}</h2>{question.learningSectionKey && <button className="section-jump" type="button" onClick={() => reviewSection(question.learningSectionKey!)}>Review the related Learn section</button>}</div><strong>{index + 1} / {questions.length}</strong></header>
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

function PracticeIntroduction({ version, count, exam, pending, error, start }: { version: number; count: number; exam: boolean; pending: boolean; error: unknown; start: () => void }) {
  return <div className="training-body practice-intro">
    <h2>{exam ? "Track exam" : "Lesson practice"}</h2>
    <p>Question set v{version} · {count} questions. {exam ? "Submit the full set to see the grade and worked answers." : "Submit each answer to see feedback and a worked solution."}</p>
    <p>Written feedback uses AI when available. Keep passwords, private data, and credentials out of your answers.</p>
    <button type="button" className="button" disabled={pending} onClick={start}>{pending ? "Starting…" : exam ? "Start exam" : "Start practice"}</button>
    {Boolean(error) && <p role="alert">{apiErrorMessage(error, "The question set could not be started.")}</p>}
  </div>;
}

function QuestionCard({ attemptId, question, refresh }: { attemptId: string; question: PracticeQuestion; refresh: () => Promise<unknown> }) {
  const coding = question.artifact?.kind === "php-practice";
  const [text, setText] = useState(question.response?.value.text ?? "");
  const [code, setCode] = useState(question.response?.value.code ?? question.artifact?.content ?? "");
  const [selected, setSelected] = useState<string[]>(question.response?.value.selected ?? []);
  const responseMutation = useMutation({
    mutationFn: (submit: boolean) => apiRequest<PracticeQuestion["response"]>(`/practice-attempts/${attemptId}/responses/${question.id}`, {
      method: "PUT", body: JSON.stringify({ response: coding ? { code } : question.options.length ? { selected } : { text }, submit }),
    }),
    onSuccess: () => void refresh(),
  });
  const response = question.response?.submitted ? question.response : responseMutation.data ?? question.response;
  const submitted = response?.submitted ?? false;
  const toggle = (key: string) => setSelected((current) => question.type === "single_choice" ? [key] : current.includes(key) ? current.filter((item) => item !== key) : [...current, key]);
  const canSubmit = question.options.length ? selected.length > 0 : Boolean((coding ? code : text).trim());

  return <article className="practice-question">
    {question.context && <aside className="question-context"><strong>Scenario</strong><p>{question.context}</p></aside>}
    <p className="practice-prompt">{question.prompt}</p>
    {question.artifact && !coding && <div className="question-artifact">
      <CodeExampleBlock code={question.artifact.content} language={question.artifact.language} label="Question code" />
    </div>}
    {coding && question.artifact ? <PhpWorkspace code={code} onChange={setCode} starter={question.artifact.content} checks={question.artifact.checks} expected={question.artifact.expected} requirements={question.artifact.requirements} localRun={question.artifact.localRun} readOnly={submitted} checkOnSubmit />
      : question.options.length > 0 ? <fieldset className="question-options" disabled={submitted || responseMutation.isPending}>
        <legend>{question.type === "multiple_choice" ? "Select all that apply" : "Select one answer"}</legend>
        {question.options.map((option, optionIndex) => <label key={option.key}>
          <input type={question.type === "multiple_choice" ? "checkbox" : "radio"} name={`question-${question.id}`} checked={(submitted ? response?.value.selected ?? [] : selected).includes(option.key)} onChange={() => toggle(option.key)} />
          <span className="question-option-copy">
            <b>{String.fromCharCode(65 + optionIndex)}</b>{option.text}
            <ChoiceVerdict optionKey={option.key} response={response} />
          </span>
        </label>)}
      </fieldset>
      : <label className="written-response"><span>Your written answer</span><textarea readOnly={submitted || responseMutation.isPending} value={text} onChange={(event) => setText(event.target.value)} placeholder="Answer the question in one to three sentences." /></label>}
    {!submitted && coding && question.hint && <ExerciseHint hint={question.hint} />}
    {!submitted && <div className="answer-actions">
      <button className="button secondary" disabled={responseMutation.isPending || !canSubmit} onClick={() => responseMutation.mutate(false)}>Save draft</button>
      <button className="button" disabled={responseMutation.isPending || !canSubmit} onClick={() => responseMutation.mutate(true)}>{coding ? "Submit code" : "Submit answer"}</button>
    </div>}
    {responseMutation.isError && <p className="error" role="alert">{apiErrorMessage(responseMutation.error, "The response could not be saved.")}</p>}
    {submitted && !response?.feedback && <p role="status">Answer saved. Feedback opens after you complete this set.</p>}
    {response?.feedback && <QuestionFeedback question={{ ...question, response }} />}
  </article>;
}

function ChoiceVerdict({ optionKey, response }: { optionKey: string; response: PracticeQuestion["response"] }) {
  if (!response?.submitted || !response.value.selected?.includes(optionKey)) return null;
  const option = response.feedback?.options.find(({ key }) => key === optionKey);
  if (!option) return null;

  return <small className={`question-option-verdict ${option.correct ? "correct" : "incorrect"}`}>
    {option.correct ? "Your choice is correct" : "Your choice is incorrect"}
  </small>;
}

function QuestionFeedback({ question }: { question: PracticeQuestion }) {
  const response = question.response!;
  const feedback = response.feedback!;
  const score = response.score;
  const verdict = feedback.state === "pending" ? "Written grading pending"
    : feedback.state === "browser" ? "Browser-graded exercise"
    : feedback.state === "local" ? "Check with local PHP"
    : score === null ? "Ungraded" : question.options.length ? (score === 100 ? "Correct" : "Incorrect")
    : (score === 100 ? "Correct" : score > 0 ? "Partially correct" : "Incorrect");

  return <section className={`question-feedback ${score !== null && score >= 70 ? "strong" : "develop"}`} aria-live="polite">
    <header>{score !== null && score >= 70 ? <CheckCircle2 /> : <AlertTriangle />}<div>
      <h3>{verdict}</h3>{score !== null && <p>{score} / 100</p>}
    </div></header>
    <h4>{question.options.length ? "Right answer" : "Worked answer"}</h4>
    <p>{feedback.answer.direct.replace(/^Select A and B:\s*/u, "")}</p>
    {feedback.answer.reasoning !== feedback.answer.direct && <><h4>Why it works</h4><p>{feedback.answer.reasoning}</p></>}
    {feedback.answer.detailed !== feedback.answer.direct && feedback.answer.detailed !== feedback.answer.reasoning && <p>{feedback.answer.detailed}</p>}
    {!question.options.length && feedback.answer.commonMistake && <p>{feedback.answer.commonMistake}</p>}
    {feedback.answer.followUp && <details><summary>{feedback.answer.followUp}</summary><p>{feedback.answer.guidance}</p></details>}
    {feedback.answer.code && <CodeExampleBlock code={feedback.answer.code} language="php" label="Worked solution" />}
    {question.options.map((item, index) => {
      const option = feedback.options.find(({ key }) => key === item.key);
      return option && <p className="option-reason" key={item.key}><strong>{String.fromCharCode(65 + index)} · {option.correct ? "Correct" : "Incorrect"}</strong> {item.text}<br />{option.rationale}</p>;
    })}
    {!!feedback.criteria?.length && <><h4>Rubric</h4><ul>{feedback.criteria.map((point) => <li key={point.label}>
      <strong>{point.label}</strong> {point.score !== undefined && `(${point.score}/100)`} {point.feedback ?? point.description}
      {point.evidence && <blockquote>{point.evidence}</blockquote>}
    </li>)}</ul></>}
    {!!feedback.gaps.length && <><h4>What to improve</h4><ul>{feedback.gaps.map((gap) => <li key={gap}>{gap}</li>)}</ul></>}
  </section>;
}

function AttemptResult({ lesson, attempt, questions, retry, pending }: { lesson: Lesson; attempt: PracticeAttempt; questions: PracticeQuestion[]; retry: () => void; pending: boolean }) {
  const label = attempt.gradingPending ? "Grade so far" : attempt.gradeScope === "objective" ? "Objective grade" : attempt.gradeScope === "partial" ? "Partial grade" : "Grade";
  return <div className="training-body attempt-result">
    <h2>{attempt.feedbackMode === "sealed" ? "Exam complete" : "Practice complete"}</h2>
    {attempt.score !== null && <p className="result-score passed">{label} {attempt.score} / 100</p>}
    {attempt.gradingPending && <p role="status">Written grading is in progress. This page updates when feedback arrives.</p>}
    {attempt.plannerOutcome === "passed" && <p><CheckCircle2 size={17} aria-hidden="true" /> Passed for your <Link to="/planner">study planner</Link>.</p>}
    {attempt.plannerOutcome === "needs_work" && <p>Your study planner records a pass at 70% of graded work. Review the feedback and try again.</p>}
    {attempt.plannerOutcome === "ungraded" && <p>A graded result is needed to record a pass in your study planner.</p>}
    {attempt.scoredWeight !== undefined && attempt.scoredWeight !== attempt.possibleWeight && <p>{attempt.scoredWeight} of {attempt.possibleWeight} available points were graded.</p>}
    <div className="button-row"><Link className="button" to={`/tracks/${lesson.track.slug}/lessons/${lesson.slug}/answers?version=${attempt.questionSetVersion}${lesson.archive ? "&history=1" : ""}`}>Full answer reference</Link>{!lesson.archive && <button className="button secondary" disabled={pending} onClick={retry}><RotateCcw size={17} /> Retry set</button>}</div>
    <section className="practice-review" aria-label="Your answers and worked solutions">
      {questions.map((question) => <details key={question.id}>
        <summary>{question.prompt}</summary>
        <div className="practice-review-grid">
          <section><h3>Your answer</h3>{question.response?.value.code !== undefined
            ? <PhpWorkspace code={question.response.value.code} starter={question.response.value.code} onChange={() => undefined} checks={question.artifact?.checks} expected={question.artifact?.expected} requirements={question.artifact?.requirements} localRun={question.artifact?.localRun} readOnly />
            : question.options.length > 0
              ? question.options.filter((option) => question.response?.value.selected?.includes(option.key)).map((option) =>
                <p key={option.key}>{option.text}<ChoiceVerdict optionKey={option.key} response={question.response} /></p>)
              : <p>{question.response?.value.text}</p>}</section>
          {question.response?.feedback && <QuestionFeedback question={question} />}
        </div>
      </details>)}
    </section>
  </div>;
}

function typeLabel(type: PracticeQuestion["type"]): string {
  return ({ short_answer: "Short answer", single_choice: "Single choice", multiple_choice: "Multiple select", artifact_analysis: "Code and artifact review", feature_design: "Feature design", production_incident: "Production incident" })[type];
}
