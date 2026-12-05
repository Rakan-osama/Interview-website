import { lazy, Suspense } from "react";

const CodeMirrorPhpEditor = lazy(() => import("./CodeMirrorPhpEditor"));

export function PhpEditor(props: { code: string; label: string; onChange?: (code: string) => void }) {
  return <Suspense fallback={<pre dir="ltr" aria-label={props.label}><code>{props.code}</code></pre>}>
    <CodeMirrorPhpEditor {...props} />
  </Suspense>;
}

export function CodeExampleBlock({ code, language, label = "PHP example" }: { code: string; language?: string; label?: string }) {
  return language?.toLowerCase() === "php" ? <PhpEditor code={code} label={label} /> : <pre dir="ltr"><code>{code}</code></pre>;
}
