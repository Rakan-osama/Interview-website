import { ChevronDown, Lightbulb } from "lucide-react";
import { useId, useState, type ReactNode } from "react";
import type { GuidedLesson, LessonLearningContent } from "../../entities/curriculum";
import { CodeExampleBlock } from "./PhpEditor";
import { downloadExercise, PhpWorkspace } from "./PhpWorkspace";

type GuidedProps = { lesson: GuidedLesson; content?: LessonLearningContent; startExam: () => void; embedded?: boolean; visuals?: ReactNode; overview?: ReactNode };

export function GuidedLessonView({ lesson, content, startExam, embedded = false, visuals, overview }: GuidedProps) {
  const exercise = lesson.exercise;
  if (lesson.teaching?.focusedPractice) return <article className={embedded ? "lesson-learning guided-lesson-content" : "training-body lesson-learning"}>
    <GuidedOpening lesson={lesson} visuals={visuals} overview={overview} />
    <div id="how-it-works"><TopicDetails lesson={lesson} content={content} /></div>
    <Interview lesson={lesson} />
    <GuidedSources lesson={lesson} content={content} startExam={startExam} />
  </article>;
  if (!exercise) return <GuidedPhpLesson lesson={lesson} content={content} startExam={startExam} embedded={embedded} visuals={visuals} overview={overview} />;

  return <article className={embedded ? "lesson-learning guided-lesson-content" : "training-body lesson-learning"}>
    <GuidedOpening lesson={lesson} visuals={visuals} overview={overview} />
    <section className="lesson-block" id="exercise">
      <h3>{exercise.kind === "fixture" ? "Run the local exercise" : exercise.label}</h3>
      {exercise.kind === "fixture" && <>
        <p>{exercise.requirements}</p>
        <p>Download the starter, run it, and edit it until the checks pass.</p>
        <button className="button secondary" onClick={() => downloadExercise(lesson.starter + "\n" + lesson.checks, exercise.fileName)}>Download starter with checks</button>
        <pre dir="ltr"><code>{exercise.runCommand}</code></pre>
      </>}
      <CodeExampleBlock code={lesson.starter} language={exercise.kind === "fixture" ? "php" : undefined} />
      <ExerciseHint hint={lesson.hint} />
    </section>
    <section className="lesson-block" id="how-it-works">
      <h3>Walk through what happens</h3>
      <ol>{lesson.steps.map((step) => <li key={step}>{step}</li>)}</ol>
      <p>{lesson.expected}</p>
      <LessonDisclosure label="Worked solution">
        <CodeExampleBlock code={lesson.solution} language={exercise.kind === "fixture" ? "php" : undefined} label="Reference fix" />
        {exercise.kind === "fixture"
          ? <button className="button secondary" onClick={() => downloadExercise(lesson.solution + "\n" + lesson.checks, exercise.fileName)}>Download reference fix with checks</button>
          : <ul>{exercise.verification.map((step) => <li key={step}>{step}</li>)}</ul>}
      </LessonDisclosure>
    </section>
    <TopicDetails lesson={lesson} content={content} />
    <Interview lesson={lesson} />
    <GuidedSources lesson={lesson} content={content} startExam={startExam} />
  </article>;
}

function GuidedSources({ lesson, content, startExam }: GuidedProps) {
  const sources = Array.from(new Map([...lesson.sources, ...(lesson.teaching?.references ?? [])].map((source) => [source.url, source])).values());
  return <section id="guided-sources" className="lesson-block">
    <h3>Sources</h3>
    {sources.some(s=>s.url.includes("laravel.com/")) && <p>This application uses Laravel 12. Check the <a href="https://laravel.com/php/docs/releases">Laravel 13 release notes</a> when applying examples to a newer project. Confirm the installed framework with <code>php artisan --version</code>.</p>}
    {sources.some(s=>s.url.includes("php.net/")) && <p>Check the runtime with <code>php -v</code> before trying newer syntax. The local API uses PHP 8.5. See <a href="https://www.php.net/supported-versions.php">PHP release support</a> for the 8.6 migration guide.</p>}
    <ul>{sources.map((source) => {
      const metadata = content?.sources.find((item) => item.url === source.url);
      return <li key={source.url}><a href={source.url} target="_blank" rel="noreferrer">{source.title}</a>{metadata && <p>{[metadata.applicableVersion, metadata.sectionLocator].filter(Boolean).join(" — ")}</p>}</li>;
    })}</ul>
    <button type="button" id={lesson.teaching?.focusedPractice ? "exercise" : undefined} className="button" onClick={startExam}>Open practice</button>
  </section>;
}

export function GuidedPhpLesson({ lesson, content, startExam, embedded = false, visuals, overview }: GuidedProps) {
  const [code, setCode] = useState(lesson.starter);

  return <article className={embedded ? "lesson-learning guided-lesson-content" : "training-body lesson-learning"}>
    <GuidedOpening lesson={lesson} visuals={visuals} overview={overview} />
    <section className="lesson-block" id="exercise">
      <h3>Try the code</h3>
      <p>Predict what the starter prints. Run it, edit it, then check your fix.</p>
      <PhpWorkspace code={code} onChange={setCode} starter={lesson.starter} checks={lesson.checks} expected={lesson.expected} />
      {!!lesson.checks && <LessonDisclosure label="Test cases"><CodeExampleBlock code={lesson.checks} language="php" label="Exercise test cases" /></LessonDisclosure>}
      <p>To run the downloaded script locally with PHP 8.3, use <code>php exercise.php</code>.</p>
      <ExerciseHint hint={lesson.hint} />
    </section>
    <section className="lesson-block" id="how-it-works">
      <h3>Walk through what happens</h3>
      <ol>{lesson.steps.map((step) => <li key={step}>{step}</li>)}</ol>
      <p>{lesson.expected}</p>
      <LessonDisclosure label="Worked solution">
        <CodeExampleBlock code={lesson.solution} language="php" label="Reference fix" />
        <button type="button" className="button secondary" onClick={() => setCode(lesson.solution)}>Load fix in editor</button>
      </LessonDisclosure>
    </section>
    <TopicDetails lesson={lesson} content={content} />
    <Interview lesson={lesson} />
    <GuidedSources lesson={lesson} content={content} startExam={startExam} />
  </article>;
}

function GuidedOpening({ lesson, visuals, overview }: { lesson: GuidedLesson; visuals?: ReactNode; overview?: ReactNode }) {
  const { presentation, opening, interview, focusedPractice } = lesson.teaching ?? {};
  return <>
    <nav className="lesson-toc" aria-label="On this page"><strong>On this page</strong>
      <ol><li><a href="#core-idea">Core idea</a></li>
        <li><a href="#how-it-works">{focusedPractice ? "Explanation and examples" : "Walkthrough"}</a></li>
        {interview && <li><a href="#in-the-interview">Interview practice</a></li>}
        <li><a href="#exercise">{focusedPractice ? "Lesson practice" : "Exercise"}</a></li>
        <li><a href="#guided-sources">Sources</a></li>
      </ol>
    </nav>
    {opening && <WorkedExample {...opening} />}
    {overview}
    {presentation === "scenario" && visuals}
    <section id="core-idea" className="guided-opening">
      <h2>{presentation === "scenario" ? "The scenario" : "What it means"}</h2>
      <p>{lesson.intro}</p><p><strong>Your goal</strong> {lesson.goal}</p>
    </section>
    {presentation !== "scenario" && visuals}
  </>;
}

export function ExerciseHint({ hint }: { hint: string }) {
  const id = useId();
  const [open, show] = useState(false);
  if (!hint) return null;
  return <aside className="exercise-hint">
    <button type="button" className="button secondary" aria-expanded={open} aria-controls={id} onClick={() => show(!open)}>
      <Lightbulb size={18} aria-hidden="true" /> {open ? "Hide hint" : "Show hint"} <ChevronDown size={16} aria-hidden="true" />
    </button>
    <div id={id} hidden={!open}><p>{hint}</p></div>
  </aside>;
}

function Interview({ lesson }: { lesson: GuidedLesson }) {
  const interview = lesson.teaching?.interview;
  if (!interview) return null;
  return <section id="in-the-interview" className="lesson-block lesson-interview">
    <h3>Interview practice</h3>
    <div className="lesson-interview-answer">
      <h4>Example opening answer</h4>
      <p>{interview.answer}</p>
    </div>
    {interview.followUps.length > 0 && <div className="lesson-interview-questions">
      <h4>Follow-up questions</h4>
      {interview.followUps.map(({ question, guidance }) => <LessonDisclosure key={question} label={question} action="answer">
        <p>{guidance}</p>
      </LessonDisclosure>)}
    </div>}
  </section>;
}

function LessonDisclosure({ label, action, children }: { label: string; action?: string; children: ReactNode }) {
  return <details className="lesson-disclosure">
    <summary>
      <span>{label}</span>
      <span className="lesson-disclosure-indicator" aria-hidden="true">
        {action && <span className="lesson-disclosure-action"><span>Show {action}</span><span>Hide {action}</span></span>}
        <ChevronDown size={18} />
      </span>
    </summary>
    <div className="lesson-disclosure-body">{children}</div>
  </details>;
}

function TopicDetails({ lesson, content }: Omit<GuidedProps, "startExam">) {
  if (lesson.teaching) {
    const sections = lesson.teaching.sections.filter(({ text }) => ![lesson.intro, lesson.expected, lesson.steps.join(" ")].includes(text));
    const examples = lesson.teaching.examples.filter((example) => example.code !== lesson.solution && example.code !== lesson.teaching?.opening?.code);
    const details = <>
    {sections.map(({ title, text }) => <section className="lesson-block" key={title}><h3>{title}</h3><p>{text}</p></section>)}
    {!!lesson.teaching.misconceptions?.length && <section className="lesson-block" id="common-mistakes"><h3>Common misunderstandings</h3>{lesson.teaching.misconceptions.map((item) => <article key={item.question}><h4>{item.question}</h4><p><strong>Mistaken answer:</strong> {item.mistake}</p><p><strong>Why it fails:</strong> {item.why}</p><p><strong>Better reasoning:</strong> {item.correction}</p></article>)}</section>}
    {examples.map((item) => <WorkedExample key={item.title} {...item} runnable={item.runnable ?? item.language === "php"} />)}
    </>;
    return lesson.teaching.presentation === "focused" && (sections.length > 0 || examples.length > 0)
      ? <details className="lesson-block supplemental-lesson"><summary>More explanation and examples</summary>{details}</details>
      : details;
  }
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
