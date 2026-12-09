import { spawn, spawnSync } from "node:child_process";
import { mkdir, readFile, writeFile } from "node:fs/promises";
import { randomUUID } from "node:crypto";
import { resolve } from "node:path";
import { fileURLToPath } from "node:url";
import WebSocket from "../node_modules/next/dist/compiled/ws/index.js";

// Local-only smoke test. Creates and removes its own synthetic user; sends no email.
const root = fileURLToPath(new URL("../", import.meta.url));
const origin = process.env.BROWSER_TEST_ORIGIN ?? "http://127.0.0.1:8000";
if (!["localhost", "127.0.0.1"].includes(new URL(origin).hostname)) throw Error("Use a local application origin.");
const profile = resolve(root, "work", `curriculum-browser-${randomUUID()}`);
await mkdir(profile, { recursive: true });
const php = (body) => {
  const result = spawnSync(process.env.PHP_BINARY ?? "php", [], { cwd: resolve(root, "platform/api"), encoding: "utf8", input: String.raw`<?php require 'vendor/autoload.php'; $app = require 'bootstrap/app.php'; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); ` + body, windowsHide: true });
  if (result.status !== 0) throw Error(`Test-user operation failed: ${result.stderr || result.stdout}`);
  return result.stdout.trim();
};
let account;
let browser;
let socket;
try {
  if (!(await fetch(`${origin}/login`, { signal: AbortSignal.timeout(10000) })).ok) throw Error("Start the local Laravel server first.");
  account = JSON.parse(php(String.raw`$password=Illuminate\Support\Str::random(48); $user=App\Models\User::factory()->create(['name'=>'Curriculum browser check','email'=>'curriculum-browser-'.Illuminate\Support\Str::uuid().'@example.test','password'=>Illuminate\Support\Facades\Hash::make($password)]); echo json_encode(['id'=>$user->id,'email'=>$user->email,'password'=>$password],JSON_THROW_ON_ERROR);`));
  browser = spawn(process.env.BROWSER_BINARY ?? "C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe", ["--headless=new", "--disable-gpu", "--disable-extensions", ...(process.env.BROWSER_TEST_NO_SANDBOX === "1" ? ["--no-sandbox"] : []), "--no-first-run", "--no-default-browser-check", "--remote-debugging-port=0", `--user-data-dir=${profile}`, "about:blank"], { windowsHide: true, stdio: "ignore" });
  let launchError;
  browser.on("error", (error) => { launchError = error; });
  let port;
  for (let attempt = 0; attempt < 60; attempt++) {
    if (launchError) throw launchError;
    try { port = (await readFile(resolve(profile, "DevToolsActivePort"), "utf8")).split("\n")[0]; break; } catch { await new Promise((done) => setTimeout(done, 250)); }
  }
  if (!port) throw Error("Browser did not expose its local debug port.");
  const targets = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json();
  socket = new WebSocket(targets.find((target) => target.type === "page").webSocketDebuggerUrl);
  await new Promise((done, reject) => { socket.addEventListener("open", done, { once: true }); socket.addEventListener("error", reject, { once: true }); });
  let next = 0;
  const pending = new Map();
  const runtimeErrors = [];
  socket.on("message", (data) => {
    const message = JSON.parse(data);
    if (message.method === "Runtime.exceptionThrown") runtimeErrors.push(message.params.exceptionDetails.text);
    const item = pending.get(message.id);
    if (item) { pending.delete(message.id); clearTimeout(item.timeout); if (message.error) item.reject(Error(message.error.message)); else item.resolve(message.result); }
  });
  const send = (method, params = {}) => new Promise((done, reject) => {
    const id = ++next;
    const timeout = setTimeout(() => { pending.delete(id); reject(Error(`Timed out: ${method}`)); }, 25000);
    pending.set(id, { resolve: done, reject, timeout }); socket.send(JSON.stringify({ id, method, params }));
  });
  const evaluate = async (expression) => {
    const result = await send("Runtime.evaluate", { expression, awaitPromise: true, returnByValue: true });
    if (result.exceptionDetails) throw Error(result.exceptionDetails.text);
    return result.result.value;
  };
  const version = await send("Browser.getVersion");
  console.log(`Connected to ${version.product}`);
  await send("Page.navigate", { url: `${origin}/login` });
  await send("Emulation.setDeviceMetricsOverride", { width: 1440, height: 1000, deviceScaleFactor: 1, mobile: false });
  await send("Runtime.enable");
  for (let attempt = 0; attempt < 60; attempt++) { if (await evaluate("Boolean(document.querySelector('input[type=email]'))")) break; await new Promise((done) => setTimeout(done, 250)); }
  const status = await evaluate(`(async()=>{await fetch('/sanctum/csrf-cookie',{credentials:'include'});const token=document.cookie.split('; ').find(c=>c.startsWith('XSRF-TOKEN='))?.slice(11);const response=await fetch('/api/v1/auth/login',{method:'POST',credentials:'include',headers:{Accept:'application/json','Content-Type':'application/json','X-XSRF-TOKEN':decodeURIComponent(token??'')},body:JSON.stringify(${JSON.stringify({ email: account.email, password: account.password })})});return response.status})()`);
  if (status !== 200) throw Error(`Synthetic sign-in failed with HTTP ${status}.`);
  const check = async (path, expected) => {
    await send("Page.navigate", { url: origin + path });
    let text = "";
    for (let attempt = 0; attempt < 80; attempt++) {
      text = await evaluate("document.body.innerText");
      if (text.includes(expected)) break;
      await new Promise((done) => setTimeout(done, 250));
    }
    if (!text.includes(expected)) throw Error(`Missing expected content at ${path}: ${expected}. Visible text: ${text.slice(0, 400)}`);
    const overflow = await evaluate("document.documentElement.scrollWidth > window.innerWidth + 2");
    if (overflow) throw Error(`Horizontal page overflow at ${path}.`);
    console.log(`PASS ${path}`);
  };
  await check("/tracks", "434");
  await check("/tracks/oop-solid-1", "Object-Oriented Programming Exam");
  await check("/tracks/solid-principles", "Dependency Inversion Principle");
  await check("/tracks/design-patterns-7", "8 questions");
  await check("/tracks/design-patterns-7/lessons/design-patterns-7-exam?tab=practice", "Start exam");
  await check("/tracks/design-patterns-7/lessons/strategy-0", "Strategy was merged");
  await check("/tracks/software-engineering-patterns-creational/lessons/singleton", "was archived when this track was consolidated");
  await check("/tracks/oop-solid-1/lessons/encapsulation-and-invariants-3", "A failed reservation leaves inventory intact");
  for (const [slug, title] of [["junior-backend", "Junior Backend Engineer"], ["mid-level-backend", "Mid-level Backend Engineer"], ["senior-backend", "Senior Backend Engineer"]]) await check(`/competencies/${slug}`, title);
  await check("/concepts/queues", "A queue stores work for later processing");
  await check("/concepts/webhook-inbox", "records authenticated incoming provider events");
  await check("/concepts/pricing-snapshot", "records the agreed amounts");
  await check("/guides/booking", "holds(quantity, expires_at, status)");
  const codeFirst = await evaluate(`(async()=>{const {data}=await(await fetch('/api/v1/tracks',{headers:{Accept:'application/json'}})).json();const track=data.find(t=>t.lessons.some(l=>l.legacyKey==='0-3'));const lesson=track.lessons.find(l=>l.legacyKey==='0-3');return '/tracks/'+track.slug+'/lessons/'+lesson.slug})()`);
  await check(codeFirst, "Two keys, one array entry");
  if (!await evaluate("document.querySelector('.guided-lesson-content h3')?.textContent === 'Two keys, one array entry'")) {
    throw Error("The code example should open this lesson.");
  }
  await check("/projects", "Applied projects");
  await check("/projects/project-0", "Fixture: capacity 1");
  await check("/projects/project-2", "Two withdrawals compete for 1,000 EGP");
  const waitFor = async (expression, message) => {
    for (let attempt = 0; attempt < 60; attempt++) {
      if (await evaluate(expression)) return;
      await new Promise((done) => setTimeout(done, 200));
    }
    throw Error(message);
  };
  const click = (label, scope = "document") => evaluate(`[...${scope}.querySelectorAll('button')].find(b=>b.textContent.trim()===${JSON.stringify(label)})?.click()`);
  await check("/tracks/oop-solid-1/lessons/encapsulation-and-invariants-3?tab=practice", "Start practice");
  await click("Start practice");
  await waitFor("Boolean(document.querySelector('button[aria-label=\"Question 5\"]'))", "The lesson practice did not load.");
  await evaluate("document.querySelector('button[aria-label=\"Question 5\"]').click()");
  await click("Show hint");
  await waitFor("document.querySelector('.exercise-hint button')?.getAttribute('aria-expanded') === 'true'", "The focused coding exercise hint did not open.");
  await check("/projects/project-2", "Two withdrawals compete for 1,000 EGP");
  const addCustom = async (title) => {
    await click("Custom task");
    await evaluate(`(() => {
      const input = document.querySelector('.planner-add-form input');
      Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value').set.call(input, ${JSON.stringify(title)});
      input.dispatchEvent(new Event('input', { bubbles: true }));
    })()`);
    await click("Add to this day");
    await waitFor(`document.body.innerText.includes(${JSON.stringify(title)})`, "The custom task was not created.");
  };
  await click("Add milestone to plan");
  await waitFor("document.body.innerText.includes('Planned')", "Project tasks were not added.");
  await check("/planner", "Define the ledger and available balance");
  await addCustom("Write a concurrency test");
  await click("Mark done", "[...document.querySelectorAll('.planner-task')].find(row=>row.innerText.includes('Write a concurrency test'))");
  await waitFor("[...document.querySelectorAll('.planner-finished')].some(row=>row.innerText.includes('Write a concurrency test'))", "The planner did not record completion.");
  await check("/planner", "Write a concurrency test");
  const sourceAndTarget = await evaluate(`(() => {
    const handle = document.querySelector('.planner-grip');
    const day = [...document.querySelectorAll('.planner-month-grid button')].find(b => b.getAttribute('aria-pressed') === 'false');
    const center = (element) => { const { x, y, width, height } = element.getBoundingClientRect(); return { x: x + width / 2, y: y + height / 2 }; };
    return { src: center(handle), dest: center(day), date: day.dataset.dropDate };
  })()`);
  const { src, dest, date } = sourceAndTarget;
  await send("Input.dispatchMouseEvent", { type: "mousePressed", ...src, button: "left", buttons: 1, clickCount: 1 });
  await send("Input.dispatchMouseEvent", { type: "mouseMoved", ...dest, button: "left", buttons: 1 });
  await send("Input.dispatchMouseEvent", { type: "mouseReleased", ...dest, button: "left", buttons: 0, clickCount: 1 });
  await waitFor(`document.querySelector('button[data-drop-date="${date}"]').getAttribute('aria-label').includes('tasks planned')`, "Dragging to a calendar day did not save the schedule.");
  const path = await evaluate("(async()=>{const tracks=await(await fetch('/api/v1/tracks',{headers:{Accept:'application/json'}})).json();const track=tracks.data.find(t=>t.slug==='data-structures-big-o-23');return '/tracks/'+track.slug+'/lessons/'+track.lessons.find(l=>l.slug==='amortized-analysis').slug})()");
  await check(path, "Helpful prerequisites");
  await click("Show hint");
  await waitFor("document.querySelector('.exercise-hint button')?.getAttribute('aria-expanded') === 'true'", "The hint button did not show the hint.");
  await click("Hide hint");
  await waitFor("document.querySelector('.exercise-hint button')?.getAttribute('aria-expanded') === 'false'", "The hint button did not hide the hint.");
  let navigationReady = false;
  for (let attempt = 0; attempt < 80; attempt++) {
    if (await evaluate("document.querySelectorAll('.training-parts a').length > 0")) { navigationReady = true; break; }
    await new Promise((done) => setTimeout(done, 250));
  }
  if (!navigationReady) throw Error("Track lesson navigation did not load.");
  const desktop = await send("Page.captureScreenshot", { format: "png" });
  await writeFile(resolve(root, "work/curriculum-desktop.png"), Buffer.from(desktop.data, "base64"));
  await send("Emulation.setDeviceMetricsOverride", { width: 390, height: 844, deviceScaleFactor: 1, mobile: true });
  await check(codeFirst, "Interview practice");
  const interviewCard = "#in-the-interview";
  await evaluate(`document.querySelector('${interviewCard} summary').click()`);
  if (!await evaluate(`Boolean(document.querySelector('${interviewCard} details[open] .lesson-disclosure-body p')?.innerText)`)) {
    throw Error("The interview question did not reveal its answer.");
  }
  await evaluate("document.querySelector('#how-it-works .lesson-disclosure summary').click()");
  if (!await evaluate("Boolean(document.querySelector('#how-it-works details[open] pre'))")) {
    throw Error("The worked solution did not open.");
  }
  await evaluate(`document.querySelector('${interviewCard}').scrollIntoView({ block: 'center' })`);
  const interviewMobile = await send("Page.captureScreenshot", { format: "png" });
  await writeFile(resolve(root, "work/interview-practice-mobile.png"), Buffer.from(interviewMobile.data, "base64"));
  await check(path, "Key terms");
  await check("/projects/project-2", "Download PHP fixture");
  await click("Expand");
  await waitFor("Boolean(document.querySelector('dialog[open]'))", "The diagram did not expand.");
  await click("Close", "document.querySelector('dialog[open]')");
  await check("/planner", "Write a concurrency test");
  await addCustom("Reconcile the provider report");
  const topTask = () => evaluate("document.querySelector('.planner-agenda section .planner-task')?.innerText");
  if ((await topTask()).includes("Reconcile the provider report")) throw Error("New tasks should appear at the end of the day.");
  await send("Emulation.setTouchEmulationEnabled", { enabled: true });
  const touchPoints = await evaluate(`(() => {
    const rows = [...document.querySelectorAll('.planner-agenda section:first-child .planner-task')];
    rows[0].scrollIntoView({ block: 'center' });
    const center = (element) => { const { x, y, width, height } = element.getBoundingClientRect(); return { x: x + width / 2, y: y + height / 2 }; };
    return { src: center(rows[1].querySelector('.planner-grip')), dest: center(rows[0]) };
  })()`);
  await send("Input.dispatchTouchEvent", { type: "touchStart", touchPoints: [touchPoints.src] });
  await send("Input.dispatchTouchEvent", { type: "touchMove", touchPoints: [touchPoints.dest] });
  await send("Input.dispatchTouchEvent", { type: "touchEnd", touchPoints: [] });
  await waitFor("document.querySelector('.planner-agenda section .planner-task')?.innerText.includes('Reconcile the provider report')", "Touch dragging did not reorder the study plan.");
  const reorder = `document.querySelector('button[aria-label="Move Reconcile the provider report down"]')`;
  await waitFor(`Boolean(${reorder} && !${reorder}.disabled)`, "The keyboard reorder control did not become available.");
  if (!await evaluate(`(${reorder}.focus(), document.activeElement === ${reorder})`)) throw Error("The keyboard reorder control could not receive focus.");
  await send("Input.dispatchKeyEvent", { type: "keyDown", key: "Enter", code: "Enter", text: "\r", windowsVirtualKeyCode: 13 });
  await send("Input.dispatchKeyEvent", { type: "keyUp", key: "Enter", code: "Enter", windowsVirtualKeyCode: 13 });
  await waitFor("!document.querySelector('.planner-agenda section .planner-task')?.innerText.includes('Reconcile the provider report')", "Keyboard reordering did not save.");
  await check("/concepts/solid", "single responsibility");
  const mobile = await send("Page.captureScreenshot", { format: "png" });
  await writeFile(resolve(root, "work/curriculum-mobile.png"), Buffer.from(mobile.data, "base64"));
  if (runtimeErrors.length) throw Error(`Browser runtime errors: ${runtimeErrors.join('; ')}`);
  console.log("Desktop and mobile curriculum smoke checks passed.");
} finally {
  socket?.close(); browser?.kill();
  if (account) {
    php(String.raw`$user=App\Models\User::where('id',${JSON.stringify(account.id)})->where('email',${JSON.stringify(account.email)})->where('name','Curriculum browser check')->first(); if(!$user)throw new RuntimeException('Synthetic test user was not found.'); Illuminate\Support\Facades\DB::table('sessions')->where('user_id',$user->id)->delete(); $user->delete();`);
    console.log("Synthetic browser account removed.");
  }
}
