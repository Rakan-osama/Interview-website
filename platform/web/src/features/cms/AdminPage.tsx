import { useMutation, useQuery } from "@tanstack/react-query";
import { useEffect, useState } from "react";
import { useFieldArray, useForm, useWatch } from "react-hook-form";
import { useNavigate, useParams } from "react-router-dom";
import { apiRequest, ensureCsrfCookie } from "../../shared/api/client";
import type { LearningSource, LessonLearningContent, LessonVisual } from "../../entities/curriculum";
import { TechnicalDiagram } from "../../shared/components/TechnicalDiagram";

type Criterion = { label: string; description: string; terms: string[]; evidenceGroups: string[][]; weight: number };
type LessonEditor = {
  version: number; title: string; objective: string; explanation: string; plainExplanation: string;
  practicalExample: string; interviewQuestion: string; modelAnswer: string; code: string;
  referenceSolution: string; commonMistake: string; pitfall: string; rubric: Criterion[];
  sources: LearningSource[]; visuals: LessonVisual[];
  learningContent: LessonLearningContent; contentDepth: "full" | "brief";
  retired: boolean; retiredAt?: string | null; supersededByLessonId: string; retirementReason: string;
};
type ContentAudit = {
  counts: Record<string, number>;
  schemaV3Concepts: number;
  issues: Record<string, number>;
  reviews: Record<string, number>;
  reviewPolicy: string;
  questionReview: {id:string;title:string;version:number;count:number}[];
};
const fields: Array<[keyof LessonEditor, string, number]> = [
  ["title", "Lesson title", 2], ["objective", "Objective", 4], ["explanation", "Full explanation", 10],
  ["plainExplanation", "Plain-language explanation", 6], ["practicalExample", "Practical example", 6],
  ["interviewQuestion", "Interview question", 5], ["modelAnswer", "Model answer", 8], ["code", "Optional code", 8],
  ["referenceSolution", "Reference solution", 8], ["commonMistake", "Common mistake", 5], ["pitfall", "Pitfall", 5],
];

export default function AdminPage() {
  const { lessonId } = useParams();
  const navigate = useNavigate();
  const [lookup, setLookup] = useState(lessonId ?? "");
  const form = useForm<LessonEditor>({ defaultValues: { rubric: [], retired: false, contentDepth: "full" } });
  const preview = useWatch({ control: form.control });
  const criteria = useFieldArray({ control: form.control, name: "rubric" });
  const lesson = useQuery({ queryKey: ["admin-lesson", lessonId], queryFn: () => apiRequest<LessonEditor>(`/lessons/${lessonId}`), enabled: Boolean(lessonId) });
  const audit = useQuery({ queryKey: ["content-audit"], queryFn: () => apiRequest<ContentAudit>("/admin/content-audit"), enabled: !lessonId });
  useEffect(() => { if (lesson.data) form.reset({ ...lesson.data, retired: Boolean(lesson.data.retiredAt) }); }, [lesson.data, form]);
  const save = useMutation({
    mutationFn: async (values: LessonEditor) => {
      await ensureCsrfCookie();
      return apiRequest(`/admin/lessons/${lessonId}`, { method: "PUT", body: JSON.stringify({
        version: values.version, title: values.title, objective: values.objective, explanation: values.explanation,
        plain_explanation: values.plainExplanation, practical_example: values.practicalExample,
        interview_question: values.interviewQuestion, model_answer: values.modelAnswer, code: values.code || null,
        reference_solution: values.referenceSolution || null, common_mistake: values.commonMistake || null,
        pitfall: values.pitfall || null, learning_content: values.learningContent,
        content_depth: values.learningContent.depth, retired: values.retired,
        superseded_by_lesson_id: values.supersededByLessonId || null,
        retirement_reason: values.retirementReason || null, criteria: values.rubric.map((criterion) => ({
          label: criterion.label, description: criterion.description, terms: criterion.terms,
          evidence_groups: criterion.evidenceGroups, weight: criterion.weight,
        })),
      }) });
    },
    onSuccess: () => void lesson.refetch(),
  });
  const review = useMutation({ mutationFn: async (status: "editorial_reviewed" | "needs_update") => {
    await ensureCsrfCookie();
    return apiRequest(`/admin/content/lesson/${lessonId}/review`, { method: "PUT", body: JSON.stringify({ status, notes: status === "editorial_reviewed" ? "Technical claims and source locators reviewed in the CMS." : "Editorial correction is required." }) });
  } });
  if (!lessonId) return <div className="page admin-audit"><section className="card form-card"><h1>Content management</h1><p>Open a lesson by its ULID to edit it with revision history.</p><label className="form-field">Lesson ULID<input value={lookup} onChange={(event) => setLookup(event.target.value)} /></label><button className="button" disabled={!lookup} onClick={() => navigate(`/admin/lessons/${lookup}`)}>Open editor</button></section>
    {audit.data && <section className="card"><h2>Curriculum audit</h2><p>{audit.data.reviewPolicy}</p><div className="audit-metrics">{Object.entries(audit.data.counts).map(([label, total]) => <article key={label}><strong>{total}</strong><span>{label}</span></article>)}</div><h3>Automated issues</h3><ul>{Object.entries(audit.data.issues).map(([label, total]) => <li key={label}><strong>{total}</strong> {label}</li>)}</ul><p><strong>{audit.data.schemaV3Concepts}</strong> schema-v3 concepts are available.</p><details><summary>Question sets needing distinct explanations</summary><p>Publish corrected answers in a new version. Historical attempts keep their original set.</p><ul>{audit.data.questionReview?.map(row=><li key={row.id}>{row.title} · v{row.version} · {row.count} flagged</li>)}</ul></details></section>}
    {audit.isError && <div className="page-state error">The audit is available only to administrators.</div>}
  </div>;
  if (lesson.isPending) return <div className="page-state">Loading editor…</div>;
  if (lesson.isError) return <div className="page-state error">The lesson could not be loaded, or you need to sign in.</div>;
  const catalogBacked = (lesson.data?.learningContent.contentRevision ?? 0) >= 4;
  return <div className="page"><h1>Content management</h1><div className="lesson-layout">
    <form className="card" onSubmit={form.handleSubmit((values) => save.mutate(values))}>
      {catalogBacked ? <section><h2>Repository-owned lesson</h2><p>This lesson is preview and review-only here. Edit its canonical topic file, run <code>curriculum:validate</code>, and publish the catalog to change learner content.</p></section> : <>
      {fields.map(([name, label, rows]) => <label className="form-field" key={name}>{label}<textarea rows={rows} {...form.register(name as keyof LessonEditor)} /></label>)}
      <label className="form-field">Structured learning content<textarea key={lesson.data?.version} rows={18} defaultValue={JSON.stringify(lesson.data?.learningContent ?? {}, null, 2)} onChange={(event) => {
        try { form.setValue("learningContent", JSON.parse(event.target.value) as LessonLearningContent); } catch { /* save remains disabled by server validation until JSON is valid */ }
      }} /></label>
      <fieldset className="card"><legend>Retirement and successor</legend><label><input type="checkbox" {...form.register("retired")} /> Retire this lesson</label><label className="form-field">Successor lesson ULID<input {...form.register("supersededByLessonId")} /></label><label className="form-field">Evidence-backed retirement rationale<textarea rows={4} {...form.register("retirementReason")} /></label></fieldset>
      <h2>Claims and weighted rubric</h2>{criteria.fields.map((criterion, index) => <fieldset className="card" key={criterion.id}><legend>Criterion {index + 1}</legend><label className="form-field">Label<input {...form.register(`rubric.${index}.label`)} /></label><label className="form-field">Canonical claim<textarea rows={3} {...form.register(`rubric.${index}.description`)} /></label><label className="form-field">Evidence groups (semicolon between groups, comma between aliases)<input defaultValue={criterion.evidenceGroups.map((group) => group.join(", ")).join("; ")} onChange={(event) => {
        const groups = event.target.value.split(";").map((group) => group.split(",").map((alias) => alias.trim()).filter(Boolean)).filter((group) => group.length);
        form.setValue(`rubric.${index}.evidenceGroups`, groups);
        form.setValue(`rubric.${index}.terms`, groups.flat());
      }} /></label><label className="form-field">Weight<input type="number" min="1" max="100" {...form.register(`rubric.${index}.weight`, { valueAsNumber: true })} /></label></fieldset>)}
      <button className="button" disabled={save.isPending}>{save.isPending ? "Saving…" : "Save and publish"}</button>
      {save.isSuccess && <p role="status">Published with a restorable revision.</p>}{save.isError && <p className="error">Save failed. Refresh if another administrator changed this version.</p>}
      </>}
      <div className="review-actions"><button type="button" className="button secondary" onClick={() => review.mutate("editorial_reviewed")}>Mark editorially reviewed</button><button type="button" className="button secondary" onClick={() => review.mutate("needs_update")}>Mark as needing an update</button></div>
      {review.isSuccess && <p role="status">Review status updated.</p>}{review.isError && <p className="error">The review status could not be updated.</p>}
    </form>
    <aside className="reading" aria-live="polite"><small>Learner preview</small><h1>{preview.title}</h1><h2>In one minute</h2><p>{preview.learningContent?.overview?.summary ?? preview.learningContent?.brief}</p><h2>What learners must understand</h2><ul>{preview.learningContent?.focusPoints?.map((point) => <li key={point.id}><strong>{point.title}</strong>: {point.explanation}</li>)}</ul><h2>Worked artifact</h2>{preview.learningContent?.artifacts?.[0] && <pre dir="ltr"><code>{preview.learningContent.artifacts[0].content}</code></pre>}<h2>Interview question</h2><p>{preview.interviewQuestion}</p>{preview.visuals?.map((visual) => visual.id ? <TechnicalDiagram key={visual.id} visual={visual as LessonVisual} /> : null)}{preview.sources?.length ? <><h2>Selected sources</h2><ul>{preview.sources.map((source) => <li key={source.url}>{source.title}</li>)}</ul></> : null}</aside>
  </div></div>;
}
