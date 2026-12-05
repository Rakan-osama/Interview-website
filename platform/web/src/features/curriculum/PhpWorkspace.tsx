import { useEffect, useRef, useState } from "react";
import { PhpEditor } from "./PhpEditor";

export function downloadExercise(program: string, fileName: string) {
  const url = URL.createObjectURL(new Blob([program], { type: "text/plain" }));
  const link = document.createElement("a");
  link.href = url;
  link.download = fileName;
  link.click();
  window.setTimeout(() => URL.revokeObjectURL(url), 1000);
}

export function PhpWorkspace({ code, onChange, starter, checks = "", expected, requirements, localRun, readOnly = false, checkOnSubmit = false }: {
  code: string; onChange: (code: string) => void; starter: string; checks?: string; expected?: string; readOnly?: boolean; checkOnSubmit?: boolean;
  requirements?: string; localRun?: { fileName: string; requirements: string; command: string };
}) {
  const [result, setResult] = useState<{ code: string; output: string; checked: boolean }>();
  const [running, setRunning] = useState(false);
  const currentRun = useRef<(() => void) | null>(null);
  const wasReadOnly = useRef(readOnly);
  useEffect(() => () => currentRun.current?.(), []);

  function run(withChecks: boolean) {
    if (currentRun.current) return;
    const program = (code.trimStart().startsWith("<?") ? code : "<?php\n" + code) + (withChecks ? "\n" + checks : "");
    setRunning(true);
    setResult(undefined);
    const finish = (output: string) => {
      currentRun.current?.();
      currentRun.current = null;
      setResult({ code, output, checked: withChecks });
      setRunning(false);
    };
    try {
      const worker = new Worker(new URL("./phpLab.worker.ts", import.meta.url), { type: "module" });
      const timeout = window.setTimeout(() => finish("PHP timed out. Check for a loop or run the script locally."), 20_000);
      currentRun.current = () => {
        window.clearTimeout(timeout);
        worker.terminate();
      };
      worker.onmessage = ({ data }: MessageEvent<string>) => finish(data);
      worker.onerror = () => finish("PHP could not start in this browser. Download the script to run it locally.");
      worker.postMessage(program);
    } catch {
      finish("PHP could not start in this browser. Download the script to run it locally.");
    }
  }

  useEffect(() => {
    const justSubmitted = readOnly && !wasReadOnly.current;
    wasReadOnly.current = readOnly;
    if (justSubmitted && checkOnSubmit && !localRun && checks && !(result?.checked && result.code === code)) {
      run(true);
    }
  });

  const output = result?.code === code ? result.output : undefined;
  const passed = output?.match(/^PASS /gm)?.length ?? 0;
  const failed = output?.match(/^FAIL /gm)?.length ?? 0;
  const expectedChecks = new Set(Array.from(checks.matchAll(/\bcheckCase\(\s*(['"])(.*?)\1/g), (match) => match[2])).size;

  return <>
    <PhpEditor code={code} label="PHP 8.3 editor" onChange={readOnly ? undefined : onChange} />
    <div className="button-row">
      {!localRun && <button type="button" className="button" disabled={running || !code.trim()} onClick={() => run(false)}>Run PHP</button>}
      {!localRun && checks && <button type="button" className="button secondary" disabled={running || !code.trim()} onClick={() => run(true)}>Run checks</button>}
      {!readOnly && <button type="button" className="button secondary" disabled={running} onClick={() => { onChange(starter); setResult(undefined); }}>Reset</button>}
      <button type="button" className="button secondary" onClick={() => downloadExercise((code.trimStart().startsWith("<?") ? code : "<?php\n" + code) + "\n" + checks, localRun?.fileName ?? "exercise.php")}>Download script</button>
    </div>
    {requirements && <p>{requirements}</p>}
    {localRun && <>
      <p>{localRun.requirements}</p>
      <pre dir="ltr"><code>{localRun.command}</code></pre>
      {expected && <p><strong>Expected result</strong> {expected}</p>}
    </>}
    <div role="status" aria-live="polite">
      {running && <p>Running PHP…</p>}
      {output && <>
        <h4>PHP output</h4>
        <pre dir="ltr"><code>{output}</code></pre>
        {result?.checked && expectedChecks > 0 && (passed + failed === expectedChecks && !/^PHP exited with status/m.test(output)
          ? <p><strong>Browser check grade {Math.round(100 * passed / expectedChecks)} / 100.</strong> {passed} of {expectedChecks} checks passed.</p>
          : <p>The script did not complete all {expectedChecks} checks.</p>)}
      </>}
      {output && expected && <p><strong>Expected result</strong> {expected}</p>}
    </div>
  </>;
}
