import { useQuery } from "@tanstack/react-query";
import { Activity, CheckCircle2, FolderKanban, Milestone, ShieldAlert, Wrench } from "lucide-react";
import type { ReactNode } from "react";
import { apiRequest } from "../../shared/api/client";

type ProjectContent = {
  scenario: string; objective: string; requirements: string[]; invariants: string[];
  milestones: Array<{ title: string; deliverable: string }>; architectureDecisions: string[];
  acceptanceTests: string[]; securityReview: string[]; observabilityPlan: string[];
  failureInjection: string; recoveryExercise: string; scaleEvolution: string[];
  deliverables: string[]; reviewQuestions: string[]; linkedLessons: Array<{ id: string; title: string }>;
  referenceStack: string[]; solutionGuide: { designRationale: string; representativeCode: string; failureAnalysis: string; runbook: string[] };
};
type Project = { id: string; title: string; description: string; content: ProjectContent };

export default function ProjectsPage() {
  const query = useQuery({ queryKey: ["projects"], queryFn: () => apiRequest<Project[]>("/projects") });
  if (query.isPending) return <div className="page-state">Loading projects…</div>;
  if (query.isError) return <div className="page-state error">The projects could not be loaded.</div>;
  return <div className="page"><header className="section-intro"><span className="eyebrow">Prove engineering judgment with working systems</span><h1>Production-grade portfolio projects</h1><p>Move from requirements and invariants through implementation, controlled failure, recovery, and a reviewable operating record.</p></header><div className="mastery-strip"><span><b>01</b> Model the guarantee</span><span><b>02</b> Build and verify</span><span><b>03</b> Fail, recover, improve</span></div><div className="project-list">{query.data.map((project, index) => <ProjectCard project={project} index={index} key={project.id} />)}</div></div>;
}

function ProjectCard({ project, index }: { project: Project; index: number }) {
  const content = project.content;
  return <article className="project-card"><div className="project-number"><FolderKanban /><span>Project {index + 1}</span></div><h2>{project.title}</h2><p>{content.scenario}</p><div className="skill-tags">{content.referenceStack.map((item) => <span key={item}>{item}</span>)}</div><ProjectList title="Engineering requirements" items={content.requirements} icon={<ShieldAlert />} /><ProjectList title="System invariants" items={content.invariants} icon={<CheckCircle2 />} /><section className="project-section"><h3><Milestone /> Delivery milestones</h3><ol className="project-milestones">{content.milestones.map((item) => <li key={item.title}><strong>{item.title}</strong><p>{item.deliverable}</p></li>)}</ol></section><ProjectList title="Acceptance and failure tests" items={content.acceptanceTests} icon={<Wrench />} /><ProjectList title="Security review" items={content.securityReview} icon={<ShieldAlert />} /><ProjectList title="Observability plan" items={content.observabilityPlan} icon={<Activity />} /><section className="project-section"><h3>Failure injection and recovery</h3><p>{content.failureInjection}</p><p>{content.recoveryExercise}</p></section><ProjectList title="Required deliverables" items={content.deliverables} icon={<CheckCircle2 />} /><ProjectList title="Final design review" items={content.reviewQuestions} icon={<CheckCircle2 />} /><details className="project-solution"><summary>Open solution guide</summary><h4>Design rationale</h4><p>{content.solutionGuide.designRationale}</p><pre dir="ltr"><code>{content.solutionGuide.representativeCode}</code></pre><h4>Failure analysis</h4><p>{content.solutionGuide.failureAnalysis}</p><ProjectList title="Operational runbook" items={content.solutionGuide.runbook} icon={<Activity />} /></details></article>;
}

function ProjectList({ title, items, icon }: { title: string; items: string[]; icon: ReactNode }) {
  return <section className="project-section"><h3>{icon}{title}</h3><ul>{items.map((item) => <li key={item}>{item}</li>)}</ul></section>;
}
