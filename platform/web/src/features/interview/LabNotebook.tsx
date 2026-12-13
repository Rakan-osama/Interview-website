import { useState } from "react";
import { useMutation, useQuery } from "@tanstack/react-query";
import { apiRequest } from "../../shared/api/client";

type Definition = { title: string; context: string; rubric: string; version: number; code?: string; review?: string; fix?: string; verification?: string; source?: string };
type Notebook = {
  definitions: Record<string, Definition>;
  runs: { id: string; slug: string; version: number; evidence: string; created_at: string; definition: Definition }[];
};

export default function LabNotebook() {
  const [slug, choose] = useState("sql-plans");
  const [drafts, update] = useState<Record<string,string>>({});
  const query = useQuery({ queryKey: ["lab-notebook"], queryFn: () => apiRequest<Notebook>("/labs") });
  const save = useMutation({
    mutationFn: (body: { slug: string; version: number; evidence: string }) =>
      apiRequest("/labs/"+body.slug+"/runs", { method: "POST", body: JSON.stringify(body) }),
    onSuccess: () => query.refetch(),
  });
  if (!query.data) return <p role="status">{query.error?.message ?? "Loading lab history…"}</p>;
  const { definitions, runs } = query.data;
  const lab = definitions[slug];
  const evidence = drafts[slug] || "";
  return <article id="notebook"><small>PRIVATE WORKSPACE</small><h2>Record a design or experiment</h2>
    <label>Exercise<select value={slug} onChange={e => {choose(e.target.value); save.reset();}}>
      {Object.entries(definitions).map(([id,d])=><option value={id} key={id}>{d.title}</option>)}
    </select></label>
    <p>{lab.context}</p>
    {lab.code && <pre>{lab.code}</pre>}
    <p><strong>Review criteria</strong> · {lab.rubric}</p>
    <form onSubmit={e=>{e.preventDefault();save.mutate({slug,version:lab.version,evidence});}}>
      <label>Decision and evidence<textarea required rows={7} maxLength={12000} value={evidence}
        placeholder="Assumptions, proposed design or query, alternative, failure test and observed result. Use synthetic data only."
        onChange={e=>{update({...drafts,[slug]:e.target.value});save.reset();}} /></label>
      <button disabled={!evidence.trim() || save.isPending}>Save new revision</button>
      {save.isSuccess && <p role="status">Revision saved. It is available in your history below.</p>}
      {save.error && <p role="alert">{save.error.message}</p>}
    </form>
    {lab.review && <details key={slug}>
      <summary>Compare your review with the worked solution</summary>
      <p>{lab.review}</p><pre>{lab.fix}</pre>
      <h3>Verification and trade-offs</h3><p>{lab.verification}</p>
      <a href={lab.source} target="_blank" rel="noreferrer">Check the official documentation</a>
    </details>}
    {runs.filter(r=>r.slug===slug).map(r=><details key={r.id}>
      <summary>{r.created_at} UTC · exercise v{r.version}</summary>
      <p>{r.definition.context}</p>{r.definition.code && <pre>{r.definition.code}</pre>}
      <p>{r.definition.rubric}</p><pre>{r.evidence}</pre>
      <button className="secondary" disabled={!!evidence} onClick={()=>update({...drafts,[slug]:r.evidence})}>Copy into empty draft</button>
    </details>)}
  </article>;
}
