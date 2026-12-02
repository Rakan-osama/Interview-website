import { PHP, loadPHPRuntime, setPhpIniEntries } from "@php-wasm/universal";
import { getPHPLoaderModule } from "@php-wasm/web-8-3";

async function readOutput(stream: ReadableStream<Uint8Array>) {
  const reader = stream.getReader();
  const decoder = new TextDecoder();
  let output = "";
  let bytes = 0;
  try {
    for (;;) {
      const { value, done } = await reader.read();
      if (done) return (output + decoder.decode()).trimEnd();
      bytes += value.byteLength;
      if (bytes > 16000) throw new Error("PHP output exceeded the exercise limit.");
      output += decoder.decode(value, { stream: true });
    }
  } finally {
    reader.releaseLock();
  }
}

self.onmessage = async ({ data: code }: MessageEvent<string>) => {
  try {
    if (typeof code !== "string" || code.length > 32000) throw new Error("The PHP script is too large.");
    const php = new PHP(await loadPHPRuntime(await getPHPLoaderModule()));
    const denyNetwork = () => { throw new Error("Networking is unavailable in this exercise."); };
    Object.assign(globalThis, { fetch: denyNetwork, WebSocket: undefined, XMLHttpRequest: undefined, EventSource: undefined });
    await setPhpIniEntries(php, {
      allow_url_fopen: "0", allow_url_include: "0", memory_limit: "32M",
      display_errors: "stderr", html_errors: "0", log_errors: "0", error_reporting: "32767",
    });
    const result = await php.runStream({ code });
    const [stdout, stderr, exitCode] = await Promise.all([readOutput(result.stdout), readOutput(result.stderr), result.exitCode]);
    const output = [stdout, stderr, exitCode ? `PHP exited with status ${exitCode}.` : ""].filter(Boolean).join("\n");
    self.postMessage(output || "PHP completed without printing anything.");
  } catch (error) {
    const details = error instanceof Error ? error.message : String(error);
    self.postMessage(details.slice(0, 16000));
  }
};
