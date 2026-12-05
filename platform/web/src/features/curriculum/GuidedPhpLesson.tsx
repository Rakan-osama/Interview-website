import { useState } from "react";
import type { GuidedLesson, LessonLearningContent } from "../../entities/curriculum";
import { CodeExampleBlock } from "./PhpEditor";
import { downloadExercise, PhpWorkspace } from "./PhpWorkspace";

type GuidedProps = { lesson: GuidedLesson; content?: LessonLearningContent; startExam: () => void };

export function GuidedLessonView({ lesson, content, startExam }: GuidedProps) {
  const exercise = lesson.exercise;
  if (!exercise) return <GuidedPhpLesson lesson={lesson} content={content} startExam={startExam} />;

  return <article className="training-body lesson-learning">
    <h2>What it means</h2>
    <p>{lesson.intro}</p>
    <p><strong>Your goal</strong> {lesson.goal}</p>
    <section className="lesson-block">
      <h3>{exercise.kind === "fixture" ? "Run the local exercise" : exercise.label}</h3>
      {exercise.kind === "fixture" && <>
        <p>{exercise.requirements}</p>
        <p>Download the starter, run it, and edit it until the checks pass.</p>
        <button className="button secondary" onClick={() => downloadExercise(lesson.starter + "\n" + lesson.checks, exercise.fileName)}>Download starter with checks</button>
        <pre dir="ltr"><code>{exercise.runCommand}</code></pre>
      </>}
      <CodeExampleBlock code={lesson.starter} language={exercise.kind === "fixture" ? "php" : undefined} />
      <details><summary>Reveal a hint</summary><p>{lesson.hint}</p></details>
    </section>
    <section className="lesson-block">
      <h3>Walk through what happens</h3>
      <ol>{lesson.steps.map((step) => <li key={step}>{step}</li>)}</ol>
      <p>{lesson.expected}</p>
      <details><summary>Show the worked fix</summary>
        <CodeExampleBlock code={lesson.solution} language={exercise.kind === "fixture" ? "php" : undefined} label="Reference fix" />
        {exercise.kind === "fixture"
          ? <button className="button secondary" onClick={() => downloadExercise(lesson.solution + "\n" + lesson.checks, exercise.fileName)}>Download reference fix with checks</button>
          : <ul>{exercise.verification.map((step) => <li key={step}>{step}</li>)}</ul>}
      </details>
    </section>
    <TopicDetails lesson={lesson} content={content} />
    <GuidedSources lesson={lesson} startExam={startExam} />
  </article>;
}

function GuidedSources({ lesson, startExam }: { lesson: GuidedLesson; startExam: () => void }) {
  const sources = Array.from(new Map([...lesson.sources, ...(lesson.teaching?.references ?? [])].map((source) => [source.url, source])).values());
  return <section className="lesson-block">
    <h3>Sources</h3>
    <ul>{sources.map((source) => <li key={source.url}><a href={source.url} target="_blank" rel="noreferrer">{source.title}</a></li>)}</ul>
    <button type="button" className="button" onClick={startExam}>Open practice</button>
  </section>;
}

export function GuidedPhpLesson({ lesson, content, startExam }: GuidedProps) {
  const [code, setCode] = useState(lesson.starter);

  return <article className="training-body lesson-learning">
    <h2>What it means</h2>
    <p>{lesson.intro}</p>
    <p><strong>Your goal</strong> {lesson.goal}</p>
    <section className="lesson-block">
      <h3>Try the code</h3>
      <p>Predict what the starter prints. Run it, edit it, then check your fix.</p>
      <PhpWorkspace code={code} onChange={setCode} starter={lesson.starter} checks={lesson.checks} expected={lesson.expected} />
      {!!lesson.checks && <details><summary>Inspect the test cases</summary><CodeExampleBlock code={lesson.checks} language="php" label="Exercise test cases" /></details>}
      <p>To run the downloaded script locally with PHP 8.3, use <code>php exercise.php</code>.</p>
      <details><summary>Reveal a hint</summary><p>{lesson.hint}</p></details>
    </section>
    <section className="lesson-block">
      <h3>Walk through what happens</h3>
      <ol>{lesson.steps.map((step) => <li key={step}>{step}</li>)}</ol>
      <p>{lesson.expected}</p>
      <details><summary>Show the reference fix</summary><CodeExampleBlock code={lesson.solution} language="php" label="Reference fix" /><button type="button" className="button secondary" onClick={() => setCode(lesson.solution)}>Load fix in editor</button></details>
    </section>
    <TopicDetails lesson={lesson} content={content} />
    <GuidedSources lesson={lesson} startExam={startExam} />
  </article>;
}

function TopicDetails({ lesson, content }: Omit<GuidedProps, "startExam">) {
  if (lesson.teaching) return <>
    {lesson.teaching.sections.map(({ title, text }) => <section className="lesson-block" key={title}><h3>{title}</h3><p>{text}</p></section>)}
    {lesson.teaching.examples.map((item) => <WorkedExample key={item.title} {...item} runnable={item.runnable ?? item.language === "php"} />)}
  </>;
  if (!content) return null;
  const sections = content.sections.filter(({ id }) => ["how-it-works", "common-mistakes", "production-use"].includes(id));
  const example = content.artifacts.find(({ kind, content: code, expectedResult }) =>
    kind !== "engineering-contract" && !/^Decision:[^\n]*\nQuestion:/i.test(code.trim())
    && !/^An observable result that satisfies/i.test(expectedResult.trim())
    && code.trim() && code.trim() !== lesson.starter.trim() && code.trim() !== lesson.solution.trim());
  return <>
    {sections.map(({ id, title, paragraphs, bullets }) => {
      const explanation = paragraphs.filter((paragraph) =>
        paragraph !== lesson.intro && !lesson.steps.includes(paragraph)
        && !/a deliberate engineering decision rather than a default tool|the team is implementing .+ concrete requirement|an observable result that satisfies/i.test(paragraph));
      return (explanation.length > 0 || bullets.length > 0) && <section className="lesson-block" key={id} id={id}>
        <h3>{title}</h3>
        {explanation.map((paragraph) => <p key={paragraph}>{paragraph}</p>)}
        {!!bullets.length && <ul>{bullets.map((bullet) => <li key={bullet}>{bullet}</li>)}</ul>}
      </section>;
    })}
    {example && <WorkedExample title={example.label} language={example.language} code={example.content} expected={example.expectedResult} walkthrough={example.walkthrough.join(" ")} />}
  </>;
}

function WorkedExample({ title, language, code, expected, walkthrough, runnable = false }: { title: string; language: string; code: string; expected: string; walkthrough: string; runnable?: boolean }) {
  const [editing, setEditing] = useState(false);
  const [sample, setSample] = useState(code);
  return <section className="lesson-block">
    <h3>{title}</h3>
    {editing ? <PhpWorkspace code={sample} starter={code} onChange={setSample} />
      : <CodeExampleBlock code={code} language={language} label={title} />}
    {runnable && !editing && <button type="button" className="button secondary" onClick={() => setEditing(true)}>Open in PHP editor</button>}
    <p><strong>Expected result</strong> {expected}</p>
    <p>{walkthrough}</p>
  </section>;
}
