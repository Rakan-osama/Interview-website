import { useEffect, useState } from "react";
import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { Link, useLocation, useNavigate, useParams, useSearchParams } from "react-router-dom";
import { apiRequest } from "../../shared/api/client";
import Labs from "./Labs";
import "./studio.css";

type Bank = {
  total: number; pages: number;
  items: { id: string; version: number; prompt: string; type: string; difficulty: string; title: string; track: string; slug: string; saved: string | null }[];
  sessions: { id: string; started_at: string; ended_at: string | null }[];
};
type Item = {
  selection_reason?: string; choice_index?: number | null; choice_correct?: number; diagnosis?: string;
  id: string; title: string; prompt: string; context?: string; artifact?: string; options: string[];
  status: string; response?: string; confidence?: number; review: number[] | null; version: number;
  followUp?:string; follow_response?:string; critical_mistake:boolean; solution?: string[]; rubric?: string[];
  answer?: { direct: string; reasoning: string; detailed: string; commonMistake: string; code?: string; followUp?: string; guidance?: string };
};
const modes = {topic:"Topic practice",mixed:"Mixed lessons",adaptive:"Adaptive interview",timed:"Timed round",role:"Role interview",sql:"SQL engineering",review:"Artifact review",design:"System design",weakness:"Weak lessons",mistakes:"Past mistakes",sealed:"Sealed mock interview"};
type Run = { mode: string; limit:number; requested:number; items: Item[]; ended: boolean; deadline: string | null };
const dimensions = ["Correctness", "Mechanism", "Application", "Trade-offs", "Verification"];
const levels = ["Incorrect or unsafe", "Terminology only", "Mechanism explained", "Applied correctly", "Justified and verified"];

export default function InterviewPage() {
  const { session } = useParams();
  const { pathname } = useLocation();
  if (pathname === "/labs") return <Labs />;
  return session ? <Session key={session} id={session} /> : <BankPage studio={pathname === "/interview-studio"} />;
}

function BankPage({ studio }: { studio: boolean }) {
  const [params, setParams] = useSearchParams();
  const navigate = useNavigate();
  const page = Number(params.get("page") || 1);
  const [count, setCount] = useState(5);
  const [minutes, setMinutes] = useState(0);
  const mode = params.get("mode") || "topic";
  const bank = useQuery({ queryKey: ["bank", params.toString()], queryFn: () => apiRequest<Bank>("/questions?" + params) });
  const start = useMutation({
    mutationFn: (question?: string) => apiRequest<{id: string}>("/interviews", {
      method: "POST", body: JSON.stringify({ ...Object.fromEntries(params), question, count: question ? 1 : count, minutes: mode==="timed" && !minutes ? 15 : minutes }),
    }),
    onSuccess: ({ id }) => navigate("/interview-studio/" + id),
  });
  const save = useMutation({
    mutationFn: ({ id, saved }: Bank["items"][number]) => apiRequest("/questions/" + id + "/bookmark", {
      method: "PUT", body: JSON.stringify({ saved: !saved }),
    }),
    onSuccess: () => bank.refetch(),
  });
  const data = bank.data;
  return <main className="page studio">
    <header><small>BACKEND LAB / PRACTICE</small><h1>{studio ? "Interview Studio" : "Question bank"}</h1>
      <p>Filter by topic, then explain your reasoning before revealing the reference answer.</p></header>
    <form key={params.toString()} className="filters" onSubmit={e => {
      e.preventDefault();
      const next = new URLSearchParams();
      new FormData(e.currentTarget).forEach((v,k) => { if (v) next.set(k, String(v)); });
      setParams(next);
    }}>
      <label>Interview mode<select name="mode" value={mode} onChange={e=>{
        const next = new URLSearchParams(params);
        next.delete("page");
        next.set("mode",e.target.value);
        if(e.target.value==="role" && !next.has("role")) next.set("role","junior-backend");
        setParams(next);
      }}>{Object.entries(modes).map(([key,label])=><option key={key} value={key}>{label}</option>)}</select></label>
      {params.has("track") && <label>Track<select name="track" defaultValue={params.get("track") || ""}>
        <option value={params.get("track") || ""}>{params.get("track")?.replace(/-\d+$/, "").replaceAll("-", " ")}</option>
        <option value="">All tracks</option>
      </select></label>}
      <label>Search<input name="q" type="search" placeholder="Lesson, concept or prompt" defaultValue={params.get("q") || ""} maxLength={120} /></label>
      <label>Role<select name="role" required={mode==="role"} defaultValue={params.get("role") || ""}><option value="">All paths</option>
        {["junior","mid-level","senior"].map(r => <option key={r} value={r+"-backend"}>{r}</option>)}</select></label>
      <label>Source engine<select name="engine" defaultValue={params.get("engine") || ""}><option value="">All sources</option>
        <option value="mysql">MySQL</option><option value="mariadb">MariaDB</option><option value="php">PHP</option><option value="parquet">Parquet</option></select></label>
      <label><span><input type="checkbox" name="retry" value="1" defaultChecked={params.has("retry")} /> Needs review</span></label>
      <label>Format<select name="type" defaultValue={params.get("type") || ""}><option value="">All formats</option>
        <option value="single_choice">Explain a choice</option><option value="artifact_analysis">Artifact review</option><option value="short_answer">Written response</option></select></label>
      <label>Difficulty<select name="difficulty" defaultValue={params.get("difficulty") || ""}><option value="">Any level</option>
        {["applied","production","junior","mid-level","senior","advanced"].map(d => <option key={d}>{d}</option>)}</select></label>
      <label><span><input type="checkbox" name="saved" value="1" defaultChecked={params.has("saved")} /> Saved only</span></label>
      <button>Search</button><Link to={studio ? "/interview-studio" : "/questions"}>Clear</Link>
    </form>
    {mode==="sealed" && <p>Answers unlock together after you submit or skip every question.</p>}
    {mode==="adaptive" && <p>Your review guides the next question. A missed choice takes priority over a high self-rating.</p>}
    {bank.isPending && <p role="status">Loading questions…</p>}
    {(bank.error || start.error || save.error) && <p role="alert">{(bank.error || start.error || save.error)?.message}</p>}
    {data && <>
      <section className="setup"><strong>{data.total} matches</strong>
        <label>Questions<select value={count} onChange={e => setCount(+e.target.value)}>{[1,3,5,10,20].map(n => <option key={n}>{n}</option>)}</select></label>
        <label>Time<select value={mode==="timed" && !minutes ? 15 : minutes} onChange={e => setMinutes(+e.target.value)}>{mode!=="timed" && <option value={0}>Untimed</option>}{[5,15,30,60].map(n => <option value={n} key={n}>{n} min</option>)}</select></label>
        <button disabled={!data.total || start.isPending} onClick={() => start.mutate(undefined)}>Start interview · {Math.min(count,data.total)}</button>
      </section>
      {studio && data.sessions.length > 0 && <details open><summary>Recent sessions</summary>{data.sessions.map(s =>
        <p className="session-link" key={s.id}><Link to={"/interview-studio/"+s.id}>{s.ended_at ? "Review" : "Resume"} · {s.started_at} UTC</Link></p>)}</details>}
      {!data.total && <p>No results. Try a broader topic or remove a filter.</p>}
      {data.items.map(q => <article key={q.id}>
        <small>Set v{q.version} · {q.difficulty} · {q.type.replaceAll("_"," ")}</small>
        <h2>{q.prompt}</h2><Link to={"/tracks/"+q.track+"/lessons/"+q.slug}>{q.title}</Link>
        <footer><button disabled={start.isPending} onClick={() => start.mutate(q.id)}>Practice this question</button>
        <button className="secondary" disabled={save.isPending} aria-pressed={!!q.saved} onClick={() => save.mutate(q)}>{q.saved ? "Unsave" : "Save"}</button></footer>
      </article>)}
      {data.pages > 1 && <footer><button disabled={page <= 1} onClick={() => setParams({...Object.fromEntries(params),page:String(page-1)})}>Previous</button>
      {page} / {data.pages}<button disabled={page >= data.pages} onClick={() => setParams({...Object.fromEntries(params),page:String(page+1)})}>Next</button></footer>}
    </>}
  </main>;
}

function Session({ id }: { id: string }) {
  const cache = useQueryClient();
  const key = ["interview",id];
  const path = "/interviews/"+id;
  const run = useQuery({ queryKey:key, queryFn:() => apiRequest<Run>(path), refetchOnWindowFocus:false });
  const [drafts, setDrafts] = useState<Record<string, Record<string,string>>>({});
  const [index,setIndex] = useState<number | null>(null);
  const [now,setNow] = useState(() => Date.now());
  useEffect(() => {
    if (!run.data?.deadline || run.data.ended) return;
    const timer = setInterval(() => setNow(Date.now()),1000);
    return () => clearInterval(timer);
  },[run.data?.deadline, run.data?.ended]);
  const change = useMutation({
    mutationFn: ({item, ...body}: {item:string; action:string; choice?:number; response?:string; confidence?:number; review?:number[]; follow?:string; critical?:boolean}) =>
      apiRequest<Run>(path+"/items/"+item, {method:"PUT",body:JSON.stringify(body)}),
    onSuccess: (data, args) => {
      cache.setQueryData(key,data);
      if (data.mode==="sealed" || ["skip","review"].includes(args.action)) setIndex(null);
    },
  });
  if (!run.data) return <p role="status">{run.error?.message || "Opening interview…"}</p>;
  const {items,ended,deadline,mode,limit,requested} = run.data;
  const sealed = mode==="sealed";
  const active = items.findIndex(x => !(sealed && x.status==="submitted") && !["assessed","skipped"].includes(x.status));
  const i = index ?? Math.max(0,active);
  const q = items[i];
  const draft = drafts[q.id] ?? {};
  const remember = (name: string, value: string) => setDrafts(all => ({
    ...all, [q.id]: {...all[q.id], [name]: value},
  }));
  const seconds = deadline ? Math.max(0,Math.ceil((Date.parse(deadline)-now)/1000)) : null;
  const assessed = items.filter(x => x.review);
  const action = (a:string) => change.mutate({item:q.id,action:a});
  return <main className="page studio">
    <Link to="/interview-studio">Back to Interview Studio</Link>
    <h1>{ended ? "Interview review" : "Question "+(i+1)+" of "+limit}</h1>
    {limit<requested && <p>Only {limit} of {requested} questions match these filters.</p>}
    {q.selection_reason && <p>{q.selection_reason}</p>}
    {seconds !== null && !ended && <strong>{seconds ? Math.floor(seconds/60)+":"+String(seconds%60).padStart(2,"0")+" remaining" : "Time expired. Skip unanswered questions to finish."}</strong>}
    <p>{assessed.length} self-assessed · {items.filter(x=>x.status==="skipped").length} skipped</p>
    {assessed.length > 0 && <div className="setup">{dimensions.map((d,n) => {
      const rated = assessed.filter(x=>x.review![n] != null);
      return rated.length ? <span key={d}>{d} <strong>{(rated.reduce((sum,x) => sum+x.review![n],0)/rated.length).toFixed(1)}/4</strong></span> : null;
    })}</div>}
    <nav aria-label="Interview questions">{items.map((x,n) => <button key={x.id} aria-current={n===i ? "step" : undefined} disabled={change.isPending} className={n===i?"":"secondary"} onClick={() => setIndex(n)}>{n+1} · {x.status}</button>)}</nav>
    {change.error && <p role="alert">{change.error.message}</p>}
    <article key={q.id}><small>{q.title} · v{q.version}</small><h2>{q.prompt}</h2>
      {q.context && <p>{q.context}</p>}{q.artifact && <pre>{q.artifact}</pre>}
      {!!q.options.length && <ol type="A">{q.options.map((o,n)=><li key={n}>{o}</li>)}</ol>}
      <fieldset disabled={change.isPending}>
        {q.status==="unanswered" && <form onSubmit={e => {
          e.preventDefault();
          const values = new FormData(e.currentTarget);
          change.mutate({item:q.id,action:"submit",choice:draft.choice ? Number(draft.choice) : undefined,response:String(values.get("answer")),confidence:Number(values.get("confidence"))});
        }}>
          <p>Drafts stay on this page while you switch questions. Submit to save a response.</p>
          {!!q.options.length && <label>Decision<select value={draft.choice ?? ""} onChange={e=>remember("choice",e.target.value)}>
            <option value="">Explanation only</option>{q.options.map((_,n)=><option key={n} value={n}>Option {String.fromCharCode(65+n)}</option>)}
          </select></label>}
          <label>Your explanation<textarea name="answer" value={draft.answer ?? ""} onChange={e => remember("answer", e.target.value)} required maxLength={12000} rows={6} /></label>
          <label>Confidence<select name="confidence" value={draft.confidence ?? "3"} onChange={e => remember("confidence", e.target.value)}>{[1,2,3,4,5].map(n=><option key={n} value={n}>{n} / 5</option>)}</select></label>
          <footer><button disabled={seconds===0}>Submit response</button><button type="button" className="secondary" onClick={()=>action("skip")}>Skip question</button></footer>
        </form>}
        {q.response && <><h3>Your response · confidence {q.confidence}/5</h3><pre>{q.response}</pre></>}
        {q.choice_index!=null && <p>Your decision was {String.fromCharCode(65+q.choice_index)}{q.choice_correct!=null && (q.choice_correct ? " · Correct" : " · Revisit this decision")}</p>}
        {q.diagnosis && <p>{q.diagnosis}</p>}
        {sealed && q.status==="submitted" && <p>Complete the other questions to unlock the review.</p>}
        {!sealed && q.status==="submitted" && <form onSubmit={e=>{
          e.preventDefault();
          change.mutate({item:q.id,action:"reveal",follow:String(new FormData(e.currentTarget).get("follow") || "")});
        }}>
          {q.followUp && seconds!==0 && <label>Optional follow-up<span className="case-text">{q.followUp}</span><textarea name="follow" value={draft.follow ?? ""} onChange={e => remember("follow", e.target.value)} rows={4} maxLength={6000}/></label>}
          <button>Reveal answer and rubric</button>
        </form>}
        {q.follow_response && <><h3>Your follow-up</h3><pre>{q.follow_response}</pre></>}
        {!!q.critical_mistake && <p>Flagged for review in the question bank.</p>}
        {q.answer && <><h3>Reference answer</h3>{q.solution?.map(x=><strong key={x}>{x}</strong>)}
          {[...new Set([q.answer.direct,q.answer.reasoning,...(q.answer.detailed===q.answer.direct+' '+q.answer.reasoning ? [] : [q.answer.detailed])])].map(x=><p className="case-text" key={x}>{x}</p>)}
          {q.answer.code && <pre>{q.answer.code}</pre>}<p>{q.answer.commonMistake}</p>
          {q.answer.followUp && <details><summary className="case-text">{q.answer.followUp}</summary><p>{q.answer.guidance}</p></details>}
          <ul>{q.rubric?.map((x,n)=><li key={n}>{x}</li>)}</ul>
        </>}
        {q.status==="revealed" && <form onSubmit={e=>{
          e.preventDefault();
          change.mutate({item:q.id,action:"review",critical:new FormData(e.currentTarget).has("critical"),review:new FormData(e.currentTarget).getAll("score").map(Number)});
        }}><h3>Self-review</h3><p>Compare the reasoning with your own. These ratings do not certify mastery.</p>
          {dimensions.map(d=><label key={d}>{d}<select name="score" required defaultValue=""><option disabled value="">Select evidence</option>{levels.map((l,n)=><option key={l} value={n}>{n} · {l}</option>)}</select></label>)}
          <label><span><input name="critical" type="checkbox" /> Critical misconception · revisit this question</span></label>
          <button>Save review</button></form>}
      </fieldset>
    </article>
  </main>;
}
