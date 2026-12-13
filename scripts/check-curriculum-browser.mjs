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
async function run() {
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
    const timeout = setTimeout(() => { pending.delete(id); reject(Error(`Timed out: ${method}`)); }, 60000);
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
    for (let attempt = 0; attempt < 240; attempt++) {
      text = await evaluate("document.body.innerText");
      if (text.includes(expected)) break;
      await new Promise((done) => setTimeout(done, 250));
    }
    if (!text.includes(expected)) throw Error(`Missing expected content at ${path}: ${expected}. Visible text: ${text.slice(0, 400)}`);
    const overflow = await evaluate("document.documentElement.scrollWidth > window.innerWidth + 2");
    if (overflow) throw Error(`Horizontal page overflow at ${path}.`);
    console.log(`PASS ${path}`);
  };
  await check("/dashboard", "Start or resume a mock interview");
  if (!await evaluate("['/interview-studio','/questions','/labs'].every(path=>document.querySelector('.dashboard-practice a[href=\"'+path+'\"]'))")) throw Error("Missing practice shortcuts");
  for (const [width,height,mobile] of [[1280,620,false],[390,568,true]]) {
    await send("Emulation.setDeviceMetricsOverride", {width,height,deviceScaleFactor:1,mobile});
    if(mobile) {
      const overview = await send("Page.captureScreenshot",{format:"png"});
      await writeFile(resolve(root,"work/dashboard-mobile.png"),Buffer.from(overview.data,"base64"));
      await evaluate("document.querySelector('.mobile-menu').click()");
    } else if (!await evaluate("document.querySelector('.dashboard-practice').getBoundingClientRect().bottom<=innerHeight")) {
      throw Error("Dashboard shortcuts are below the fold");
    }
    await new Promise(done=>setTimeout(done,350));
    await evaluate("document.querySelector('.sidebar-scroll').scrollTop=0");
    await send("Input.dispatchMouseEvent",{type:"mouseWheel",x:110,y:244,deltaX:0,deltaY:1200});
    await new Promise(done=>setTimeout(done,500));
    if(!await evaluate(`(()=>{
      const menu = document.querySelector('.sidebar-scroll');
      const last = menu.querySelector('a[href="/resources"]').getBoundingClientRect();
      const account = document.querySelector('.sidebar-account').getBoundingClientRect();
      return window.scrollY===0 && menu.scrollTop>0 && last.left>=0 && last.bottom<=account.top && account.bottom<=innerHeight && menu.scrollWidth<=menu.clientWidth;
    })()`)) throw Error("Sidebar scroll or account overflow at "+width);
    const capture = await send("Page.captureScreenshot", {format:"png"});
    await writeFile(resolve(root,"work/dashboard-"+width+".png"),Buffer.from(capture.data,"base64"));
    if(mobile) {
      await send("Input.dispatchKeyEvent",{type:"keyDown",key:"Escape",code:"Escape",windowsVirtualKeyCode:27});
      await new Promise(done=>setTimeout(done,280));
      if(!await evaluate("document.activeElement===document.querySelector('.mobile-menu') && !document.querySelector('.sidebar.open')")) throw Error("Mobile menu did not return focus");
    }
    console.log("PASS independent dashboard scrolling",width);
  }
  await send("Emulation.setDeviceMetricsOverride", {width:1440,height:1000,deviceScaleFactor:1,mobile:false});
  if (process.argv.includes("--links-only")) {
    const paths = await evaluate("[...document.querySelectorAll('.sidebar-nav a')].map(a=>a.getAttribute('href'))");
    if(paths.length < 20 || new Set(paths).size !== paths.length) throw Error("Sidebar destinations missing or duplicated");
    for(const path of paths) {
      await evaluate(`document.querySelector('.sidebar-nav a[href="'+${JSON.stringify(path)}+'"]').click()`);
      let ready = false;
      for(let i=0;i<90 && !ready;i++){
        await new Promise(done=>setTimeout(done,200));
        ready = await evaluate(`location.pathname+location.search+location.hash===${JSON.stringify(path)}
          && !!document.querySelector('.sidebar-nav a[aria-current="page"]')
          && !!document.querySelector('main h1,main h2')
          && (!location.hash || !!document.getElementById(location.hash.slice(1)))
          && !/Page not found|Unable to load/i.test(document.querySelector('main').innerText)`);
      }
      if(!ready) throw Error("Unresolved destination "+path+" "+await evaluate("document.body.innerText.slice(-300)"));
      console.log("PASS sidebar",path);
    }
    await check("/unknown-destination-for-browser-test","Page not found");
    await check("/interview-studio?mode=sealed","unlock together");
    await check("/interview-studio?mode=adaptive","Your review guides");
    if (runtimeErrors.length) throw Error(runtimeErrors.join("; "));
    return;
  }
  if (process.argv.includes("--dashboard-only")) {
    if (runtimeErrors.length) throw Error(runtimeErrors.join("; "));
    return;
  }
  await check("/tracks", "Data Warehousing");
  if (!await evaluate("document.querySelectorAll('.track-card').length===79")) throw Error("Incomplete track catalog");
  await evaluate("document.querySelector('.track-filters input').focus()");
  await send("Input.insertText",{text:"Bronze ingestion"});
  await new Promise(done=>setTimeout(done,500));
  if (!await evaluate("document.querySelectorAll('.track-card').length===1 && document.querySelector('.track-card').innerText.includes('Bronze ingestion')")) throw Error("Lesson search failed");
  await evaluate("document.querySelectorAll('.track-filters select')[1].value='advanced'; document.querySelectorAll('.track-filters select')[1].dispatchEvent(new Event('change',{bubbles:true}))");
  await new Promise(done=>setTimeout(done,450));
  if (!await evaluate("document.querySelector('.track-meta a')?.innerText.includes('9 advanced questions')")) throw Error("Difficulty filter count failed");
  const bankPath = await evaluate("document.querySelector('.track-meta a').getAttribute('href')");
  await check(bankPath,"9 matches");
  await check("/tracks/solid-principles", "Apply this track");
  if(!await evaluate("document.querySelector('.lesson-sequence')?.innerText.includes('Set v11')")) throw Error("Current LSP set missing");
  const mockPath = await evaluate("document.querySelector('a[href*=\"interview-studio?track=solid-principles\"]')?.getAttribute('href')");
  if(!mockPath?.includes("mode=sealed")) throw Error("Track mock is not sealed");
  await check(mockPath, "unlock together");
  await check("/questions?track=solid-principles&q=replacement%20cache","Set v11");
  await check("/tracks/oop-solid-1", "Represent a finished evaluation");
  if (!await evaluate("document.body.innerText.includes('Keep order transitions legal')")) throw Error("Old OOP objective");
  await check("/tracks/oop-solid-1/lessons/encapsulation-and-invariants-3","An order exposes its mutable delivery address");
  await evaluate("Array.from(document.querySelectorAll('summary')).find(el=>el.textContent.includes('mutable delivery address')).click()");
  if(!await evaluate("document.body.innerText.includes('persisted shipping address')")) throw Error("Missing applied follow-up answer");
  await check("/tracks/design-patterns-7", "144");
  await check("/interview-studio?track=design-patterns-7","144 matches");
  await check("/tracks", "Data Warehousing");
  await writeFile(resolve(root,"work/tracks-desktop.png"), Buffer.from((await send("Page.captureScreenshot",{format:"png"})).data,"base64"));
  await send("Emulation.setDeviceMetricsOverride",{width:375,height:760,deviceScaleFactor:1,mobile:true});
  await check("/tracks", "Data Warehousing");
  await check("/tracks/data-warehousing","Mock interview");
  await writeFile(resolve(root,"work/track-mobile.png"), Buffer.from((await send("Page.captureScreenshot",{format:"png"})).data,"base64"));
  const reloadNotice = await evaluate(`(async () => {
    const original = window.fetch;
    try {
      window.fetch = (url,...args) => url === "/spa/index.html"
        ? Promise.resolve(new Response('<script type="module" src="/spa/assets/updated.js"></script>'))
        : original(url,...args);
      document.dispatchEvent(new Event("visibilitychange"));
      await new Promise(resolve=>setTimeout(resolve,400));
      return document.querySelector('.workspace-update')?.innerText.includes('Save your work');
    } finally { window.fetch=original; }
  })()`);
  if(!reloadNotice) throw Error("Missing update notice for stale browser tab");
  console.log("PASS update notice without forced reload");
  if (process.argv.includes("--tracks-only")) {
    if (runtimeErrors.length) throw Error(runtimeErrors.join("; "));
    return;
  }
  await send("Emulation.setDeviceMetricsOverride",{width:1440,height:1000,deviceScaleFactor:1,mobile:false});
  await check("/questions?q=Encapsulation", "Practice this question");
  await check("/interview-studio?q=Encapsulation", "Practice this question");
  await evaluate("document.querySelector('.studio article button').click()");
  const waitForStudio = async (text) => {
    for (let attempt = 0; attempt < 100; attempt++) {
      if (await evaluate(`document.body.innerText.includes(${JSON.stringify(text)})`)) return;
      await new Promise(resolve => setTimeout(resolve, 250));
    }
    throw Error("Missing interview state " + text + " on " + await evaluate("location.pathname + document.body.innerText.slice(-300)"));
  };
  await waitForStudio("Submit response");
  const interviewPath = await evaluate("location.pathname");
  await evaluate("document.querySelector('textarea[name=answer]').value='Require an explicit transition and test rejected states.';document.querySelector('.studio fieldset form').requestSubmit()");
  await waitForStudio("Reveal answer and rubric");
  await check(interviewPath, "Reveal answer and rubric");
  if (await evaluate("document.body.innerText.includes('Reference answer')")) throw Error("Premature answer reveal");
  await evaluate("document.querySelector('.studio fieldset form').requestSubmit()");
  await waitForStudio("Save review");
  await evaluate("document.querySelectorAll('select[name=score]').forEach(x=>x.value='3');document.querySelector('.studio fieldset form').requestSubmit()");
  await waitForStudio("Interview review");
  await check("/interview-studio", "Practice this question");
  await evaluate("document.querySelector('.studio .setup select').value='3';document.querySelector('.studio .setup select').dispatchEvent(new Event('change',{bubbles:true}))");
  await evaluate("document.querySelector('.studio .setup button').focus()");
  await send("Input.dispatchKeyEvent",{type:"keyDown",key:"Enter",code:"Enter",windowsVirtualKeyCode:13,text:"\r"});
  await send("Input.dispatchKeyEvent",{type:"keyUp",key:"Enter",code:"Enter",windowsVirtualKeyCode:13});
  await waitForStudio("Question 1 of 3");
  await evaluate("document.querySelector('textarea[name=answer]').focus()");
  await send("Input.insertText",{text:"Pending reasoning"});
  await evaluate("document.querySelectorAll('.studio nav button')[1].click()");
  await waitForStudio("Question 2 of 3");
  if(await evaluate("document.querySelector('textarea[name=answer]').value")) throw Error("Draft leaked to another question");
  await evaluate("document.querySelector('.studio nav button').click()");
  await waitForStudio("Question 1 of 3");
  if(!await evaluate("document.querySelector('textarea[name=answer]').value==='Pending reasoning'")) throw Error("Switching questions lost a draft");
  console.log("PASS keyboard start and question draft isolation");
  await check("/labs", "Record a design or experiment");
  await evaluate("document.querySelector('#notebook select').value='review-reference';document.querySelector('#notebook select').dispatchEvent(new Event('change',{bubbles:true}))");
  await waitForStudio("A transform doubles every amount");
  await evaluate("document.querySelector('#notebook textarea').focus()");
  await send("Input.insertText",{text:"Expect 2, 4, 4. Break the alias and assert 2, 4, 6."});
  await evaluate("document.querySelector('#notebook form').requestSubmit()");
  await waitForStudio("Revision saved");
  await evaluate("document.querySelector('#notebook details summary').click()");
  await waitForStudio("unset($amount)");
  console.log("PASS notebook review and saved evidence");
  await check("/tracks/data-warehousing/lessons/warehouse-gold", "Gold metrics");
  await check("/tracks/database-performance-5/lessons/mysql-execution-plans", "MySQL execution plans");
  await check("/tracks/data-warehousing", "Bronze ingestion");
  await check("/tracks/oop-solid-1", "Object-Oriented Programming Exam");
  await check("/tracks/solid-principles", "Dependency Inversion Principle");
  await check("/tracks/design-patterns-7", "12 questions");
  await check("/tracks/design-patterns-7/lessons/design-patterns-7-exam?tab=practice", "Start exam");
  await check("/tracks/design-patterns-7/lessons/strategy-0", "Strategy was merged");
  await check("/tracks/software-engineering-patterns-creational/lessons/singleton", "Singleton");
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
  await check("/labs", "Find the cheapest ordered read");
  await check("/questions?q=Encapsulation", "Practice this question");
  const mobile = await send("Page.captureScreenshot", { format: "png" });
  await writeFile(resolve(root, "work/curriculum-mobile.png"), Buffer.from(mobile.data, "base64"));
  if (runtimeErrors.length) throw Error(`Browser runtime errors: ${runtimeErrors.join('; ')}`);
  console.log("Desktop and mobile curriculum smoke checks passed.");
}

try {
  await run();
} finally {
  socket?.close(); browser?.kill();
  if (account) {
    php(String.raw`$user=App\Models\User::where('id',${JSON.stringify(account.id)})->where('email',${JSON.stringify(account.email)})->where('name','Curriculum browser check')->first(); if(!$user)throw new RuntimeException('Synthetic test user was not found.'); Illuminate\Support\Facades\DB::table('sessions')->where('user_id',$user->id)->delete(); $user->delete();`);
    console.log("Synthetic browser account removed.");
  }
}
