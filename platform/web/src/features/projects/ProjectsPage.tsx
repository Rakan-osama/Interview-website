import { useQuery } from "@tanstack/react-query";
import { ArrowRight, Check, Layers3, ShieldAlert } from "lucide-react";
import { useEffect, type ReactNode } from "react";
import { Link, Navigate, useLocation, useParams } from "react-router-dom";
import type { LessonVisual } from "../../entities/curriculum";
import { apiRequest } from "../../shared/api/client";
import { TechnicalDiagram } from "../../shared/components/TechnicalDiagram";
import { AddToPlan } from "../planner/AddToPlan";
import { downloadExercise } from "../curriculum/PhpWorkspace";

type ProjectTask = { id: string; title: string; deliverable: string; verification: string; lessonIndexes: number[] };
type Walkthrough = {
  overview: string; architecture: string; decisions: string[];
  milestones: Array<{ id: string; title: string; tasks: ProjectTask[] }>;
  visuals?: LessonVisual[];
  references?: Array<{ title: string; url: string }>;
  providerFixture?: string;
};
type ProjectContent = {
  fixture?: Record<string, unknown>; walkthrough?: Walkthrough;
  scenario: string; objective: string; requirements: string[]; invariants: string[];
  milestones: Array<{ title: string; deliverable: string }>; architectureDecisions: string[];
  acceptanceTests: string[]; securityReview: string[]; observabilityPlan: string[];
  failureInjection: string; recoveryExercise: string; scaleEvolution: string[];
  deliverables: string[]; reviewQuestions: string[]; linkedLessons: Array<{ id: string; title: string; slug?: string; trackSlug?: string }>;
  referenceStack: string[]; solutionGuide: { designRationale: string; representativeCode: string; failureAnalysis: string; runbook: string[] };
};
type Project = {
  id: string; slug: string; title: string; description: string; content: ProjectContent;
  taskStatus?: Record<string, "planned" | "done">;
};

export default function ProjectsPage() {
  const { projectSlug } = useParams();
  const { hash } = useLocation();
  if (projectSlug) return <ProjectDetail slug={projectSlug} hash={hash} />;
  if (hash.startsWith("#project-")) return <Navigate to={`/projects/${encodeURIComponent(hash.slice(9))}`} replace />;
  return <ProjectCatalog />;
}

function ProjectCatalog() {
  const query = useQuery({ queryKey: ["projects"], queryFn: () => apiRequest<Project[]>("/projects") });
  if (query.isPending) return <p className="page-state">Loading projects…</p>;
  if (!query.data) return <p className="page-state error">The projects could not be loaded.</p>;
  return <div className="page">
    <header className="section-intro"><h1>Applied projects</h1><p>Follow a project from architecture and requirements to implementation, failure tests, and recovery.</p></header>
    <div className="project-catalog">
      {query.data.map((project) => <article className="project-card" key={project.id}>
        <h2><Link to={`/projects/${project.slug}`}>{project.title}</Link></h2>
        <p>{project.content.walkthrough?.overview ?? project.description}</p>
        <Link className="button secondary" to={`/projects/${project.slug}`}>Open project <ArrowRight size={16} /></Link>
      </article>)}
    </div>
  </div>;
}

function ProjectDetail({ slug, hash }: { slug: string; hash: string }) {
  const query = useQuery({ queryKey: ["project", slug], queryFn: () => apiRequest<Project>(`/projects/${encodeURIComponent(slug)}`) });
  const projectId = query.data?.id;
  useEffect(() => {
    if (projectId && hash) document.getElementById(hash.slice(1))?.scrollIntoView();
  }, [hash, projectId]);
  if (query.isPending) return <p className="page-state">Loading project…</p>;
  if (!query.data) return <div className="page-state"><p>The project could not be loaded.</p><Link to="/projects">Browse applied projects</Link></div>;
  const project = query.data;
  const { content } = project;
  const walkthrough = content.walkthrough;
  const providerFixture = walkthrough?.providerFixture;
  return <article className="page project-detail">
    <Link className="back-link" to="/projects">All applied projects</Link>
    <header className="section-intro"><h1>{project.title}</h1><p>{walkthrough?.overview ?? content.objective}</p></header>
    <nav className="project-nav" aria-label="On this page"><a href="#architecture">Architecture</a><a href="#build-plan">Build plan</a><a href="#verification">Testing and recovery</a></nav>
    <section className="project-card" id="architecture">
      <h2><Layers3 size={22} /> Architecture</h2>
      {walkthrough && <p>{walkthrough.architecture}</p>}
      {walkthrough?.visuals?.filter((visual) => visual.kind === "architecture").map((visual) => <TechnicalDiagram key={visual.id} visual={visual} />)}
      <ProjectList title="Design decisions" items={walkthrough?.decisions ?? content.architectureDecisions} />
      <ProjectList title="Engineering requirements" items={content.requirements} />
      <ProjectList title="System invariants" items={content.invariants} />
      {!!content.linkedLessons.length && <section className="project-section"><h3>Prepare with these lessons</h3><LessonLinks lessons={content.linkedLessons} /></section>}
    </section>
    <section className="project-card" id="build-plan">
      <h2>Build plan</h2>
      {walkthrough ? <div className="project-build-plan">{walkthrough.milestones.map((milestone) => <section className="project-milestone" key={milestone.id}>
        <div className="project-milestone-heading"><h3>{milestone.title}</h3>
          {milestone.tasks.some((task) => !project.taskStatus?.[task.id]) && <AddToPlan source={{ kind: "project", projectSlug: slug, milestoneId: milestone.id }} label="Add milestone to plan" />}</div>
        <ol>{milestone.tasks.map((task) => {
          const status = project.taskStatus?.[task.id];
          const lessons = task.lessonIndexes.flatMap((index) => content.linkedLessons[index] ? [content.linkedLessons[index]] : []);
          return <li id={`task-${task.id}`} key={task.id}><div className="project-task-heading"><h4>{task.title}</h4>
            {status && <span className={`project-task-state ${status}`}>{status === "done" && <Check size={14} />}{status === "done" ? "Done" : "Planned"}</span>}</div>
            <p>{task.deliverable}</p><p><strong>Verify</strong> {task.verification}</p>
            {!!lessons.length && <LessonLinks lessons={lessons} />}
            {status ? <Link className="text-link" to="/planner">Open study planner</Link>
              : <AddToPlan source={{ kind: "project", projectSlug: slug, projectStep: task.id }} label="Add step to plan" />}
          </li>;
        })}</ol>
      </section>)}</div> : <ol>{content.milestones.map((milestone) => <li key={milestone.title}><strong>{milestone.title}</strong><p>{milestone.deliverable}</p></li>)}</ol>}
    </section>
    <section className="project-card" id="verification">
      <h2><ShieldAlert size={22} /> Testing and recovery</h2>
      <p>{content.scenario}</p>
      {walkthrough?.visuals?.filter((visual) => visual.kind !== "architecture").map((visual) => <TechnicalDiagram key={visual.id} visual={visual} />)}
      {content.fixture && <ProjectSection title="Exercise fixture"><pre dir="ltr"><code>{JSON.stringify(content.fixture, null, 2)}</code></pre></ProjectSection>}
      {providerFixture && <ProjectSection title="Run the fake payment provider">
        <p>Run <code>php wallet-provider.php</code> to compare success, decline, temporary failure, and response loss. The fixture retains provider state for one run so you can inspect the outcome and replay the same operation key.</p>
        <button type="button" className="button secondary" onClick={() => downloadExercise(providerFixture, "wallet-provider.php")}>Download PHP fixture</button>
        <details className="project-solution"><summary>Show provider fixture code</summary><pre dir="ltr"><code>{providerFixture}</code></pre></details>
      </ProjectSection>}
      <ProjectSection title="Failure exercise"><p>{content.failureInjection}</p><p>{content.recoveryExercise}</p></ProjectSection>
      <ProjectList title="Acceptance tests" items={content.acceptanceTests} />
      <ProjectList title="Security review" items={content.securityReview} />
      <ProjectList title="Observability plan" items={content.observabilityPlan} />
      <ProjectList title="Scaling decisions" items={content.scaleEvolution} />
      <ProjectList title="Deliverables" items={content.deliverables} />
      <ProjectList title="Interview review questions" items={content.reviewQuestions} />
      {!!walkthrough?.references?.length && <ProjectSection title="References"><ul>{walkthrough.references.map(({ title, url }) =>
        <li key={url}><a href={url} target="_blank" rel="noreferrer">{title}</a></li>)}</ul></ProjectSection>}
      <details className="project-solution"><summary>Show solution guide</summary><h3>Design rationale</h3><p>{content.solutionGuide.designRationale}</p>
        <pre dir="ltr"><code>{content.solutionGuide.representativeCode}</code></pre><h3>Failure analysis</h3><p>{content.solutionGuide.failureAnalysis}</p>
        <ProjectList title="Operational runbook" items={content.solutionGuide.runbook} /></details>
    </section>
  </article>;
}

function LessonLinks({ lessons }: { lessons: ProjectContent["linkedLessons"] }) {
  return <ul className="project-lesson-links">{lessons.map((lesson) => <li key={lesson.id}>{lesson.trackSlug && lesson.slug
    ? <Link to={`/tracks/${lesson.trackSlug}/lessons/${lesson.slug}`}>{lesson.title}</Link> : lesson.title}</li>)}</ul>;
}

function ProjectSection({ title, children }: { title: string; children: ReactNode }) {
  return <section className="project-section"><h3>{title}</h3>{children}</section>;
}

function ProjectList({ title, items }: { title: string; items: string[] }) {
  return items?.length ? <ProjectSection title={title}><ul>{items.map((item) => <li key={item}>{item}</li>)}</ul></ProjectSection> : null;
}
