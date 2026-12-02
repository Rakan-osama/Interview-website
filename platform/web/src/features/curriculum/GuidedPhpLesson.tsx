import { useEffect, useRef, useState } from "react";
import type { GuidedLesson } from "../../entities/curriculum";

function downloadExercise(program: string, fileName: string) {
  const url = URL.createObjectURL(new Blob([program], { type: "text/plain" }));
  const link = document.createElement("a");
  link.href = url;
  link.download = fileName;
  link.click();
  window.setTimeout(() => URL.revokeObjectURL(url), 1000);
}

export function GuidedLessonView({ lesson, startExam }: { lesson: GuidedLesson; startExam: () => void }) {
  const exercise = lesson.exercise;
  if (!exercise) return <GuidedPhpLesson lesson={lesson} startExam={startExam} />;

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
      <pre dir="ltr"><code>{lesson.starter}</code></pre>
      <details><summary>Reveal a hint</summary><p>{lesson.hint}</p></details>
    </section>
    <section className="lesson-block">
      <h3>Walk through what happens</h3>
      <ol>{lesson.steps.map((step) => <li key={step}>{step}</li>)}</ol>
      <p>{lesson.expected}</p>
      <details><summary>Show the worked fix</summary>
        <pre dir="ltr"><code>{lesson.solution}</code></pre>
        {exercise.kind === "fixture"
          ? <button className="button secondary" onClick={() => downloadExercise(lesson.solution + "\n" + lesson.checks, exercise.fileName)}>Download reference fix with checks</button>
          : <ul>{exercise.verification.map((step) => <li key={step}>{step}</li>)}</ul>}
      </details>
    </section>
    <GuidedSources lesson={lesson} startExam={startExam} />
  </article>;
}

function GuidedSources({ lesson, startExam }: { lesson: GuidedLesson; startExam: () => void }) {
  return <section className="lesson-block">
    <h3>Sources</h3>
    <ul>{lesson.sources.map((source) => <li key={source.url}><a href={source.url} target="_blank" rel="noreferrer">{source.title}</a></li>)}</ul>
    <button type="button" className="button" onClick={startExam}>Open the lesson exam</button>
  </section>;
}

export function GuidedPhpLesson({ lesson, startExam }: { lesson: GuidedLesson; startExam: () => void }) {
  const [code, setCode] = useState(lesson.starter);
  const [output, setOutput] = useState("");
  const [running, setRunning] = useState(false);
  const currentRun = useRef<(() => void) | null>(null);
  useEffect(() => () => currentRun.current?.(), []);

  function run(withChecks: boolean) {
    if (currentRun.current) return;
    const program = withChecks ? code + "\n" + lesson.checks : code;
    setOutput("");
    setRunning(true);
    const finish = (message: string) => {
      currentRun.current?.();
      currentRun.current = null;
      setOutput(message);
      setRunning(false);
    };
    try {
      const worker = new Worker(new URL("./phpLab.worker.ts", import.meta.url), { type: "module" });
      const timeout = window.setTimeout(() => finish("PHP timed out. Try again or download the script to run locally."), 20_000);
      currentRun.current = () => {
        window.clearTimeout(timeout);
        worker.terminate();
      };
      worker.onmessage = ({ data }: MessageEvent<string>) => finish(data);
      worker.onerror = () => finish("PHP could not start in this browser. Download the script to run locally.");
      worker.postMessage(program);
    } catch {
      finish("PHP could not start in this browser. Download the script to run locally.");
    }
  }

  return <article className="training-body lesson-learning">
    <h2>What it means</h2>
    <p>{lesson.intro}</p>
    <p><strong>Your goal</strong> {lesson.goal}</p>
    <section className="lesson-block">
      <h3>Try the code</h3>
      <p>Predict what the starter prints. Run it, edit it, then check your fix.</p>
      <label className="written-response"><span>PHP 8.3 editor</span><textarea className="php-lab-editor" dir="ltr" spellCheck={false} value={code} maxLength={16000} onChange={(event) => setCode(event.target.value)} /></label>
      <div className="button-row">
        <button type="button" className="button" disabled={running || !code.trim()} onClick={() => run(false)}>Run</button>
        <button type="button" className="button secondary" disabled={running || !code.trim()} onClick={() => run(true)}>Run checks</button>
        <button type="button" className="button secondary" disabled={running} onClick={() => { setCode(lesson.starter); setOutput(""); }}>Reset</button>
        <button type="button" className="button secondary" onClick={() => downloadExercise(code + "\n" + lesson.checks, "exercise.php")}>Download script</button>
      </div>
      <div role="status" aria-live="polite">{running ? <p>Running PHP…</p> : output && <pre><code>{output}</code></pre>}</div>
      <p>To run the downloaded script locally with PHP 8.3, use <code>php exercise.php</code>.</p>
      <details><summary>Reveal a hint</summary><p>{lesson.hint}</p></details>
    </section>
    <section className="lesson-block">
      <h3>Walk through what happens</h3>
      <ol>{lesson.steps.map((step) => <li key={step}>{step}</li>)}</ol>
      <p>{lesson.expected}</p>
      <details><summary>Show the reference fix</summary><pre dir="ltr"><code>{lesson.solution}</code></pre><button type="button" className="button secondary" disabled={running} onClick={() => { setCode(lesson.solution); setOutput(""); }}>Load fix in editor</button></details>
    </section>
    <GuidedSources lesson={lesson} startExam={startExam} />
  </article>;
}
