import { useQuery } from "@tanstack/react-query";
import { ArrowRight, Check, Circle } from "lucide-react";
import { Link, useParams } from "react-router-dom";
import type { Competency, InterviewLevel } from "../../entities/curriculum";
import { apiRequest } from "../../shared/api/client";
import { InterviewTopicIndex } from "../curriculum/InterviewChecklist";

const roles: Record<string, InterviewLevel> = { "junior-backend": "junior", "mid-level-backend": "mid-level", "senior-backend": "senior" };

export default function CompetencyDetailPage() {
  const { slug } = useParams();
  const query = useQuery({ queryKey: ["competency", slug], queryFn: () => apiRequest<Competency & { evidence: {labs:number;reviews:number;scores:number[]} }>(`/competencies/${slug}`) });
  if (query.isPending) return <div className="page-state">Loading competency...</div>;
  if (!query.data) return <div className="page-state error">The competency could not be found.</div>;
  const hub = query.data;
  const topicMap = new Map(hub.modules.flatMap((module) => (module.lessons ?? [])
    .flatMap((lesson) => (lesson.interviewTopics ?? []).map((topic) => [topic.id, {
      ...topic, href: "/tracks/" + lesson.track.slug + "/lessons/" + lesson.slug + "#" + topic.id,
    }] as const))));

  return <div className="page competency-detail"><Link className="back-link" to="/competencies">All competencies</Link>
    <header className="competency-hero"><div><span className="eyebrow">Ordered competency path</span><h1>{hub.title}</h1><p>{hub.summary}</p></div><div className="track-score"><strong>{hub.progress.completed}/{hub.progress.total}</strong><span>lessons complete</span></div></header>
    <section className="competency-outcomes"><h2>Practice evidence</h2>
      <p>{hub.evidence.labs} labs with saved work · {hub.evidence.reviews} interview self-reviews</p>
      {hub.evidence.scores.length > 0 && <p>{["Correctness","Mechanism","Application","Trade-offs","Verification"].slice(0,hub.evidence.scores.length).map((label,i)=>label+" "+hub.evidence.scores[i]+"/4").join(" · ")}</p>}
      <p>Self-ratings are separate from completion and verified assessment results.</p>
      <Link to={"/interview-studio?role="+hub.slug}>Practice this path</Link>
    </section>
    <section className="competency-outcomes"><h2>What you will be able to do</h2><ul>{hub.outcomes.map((outcome) => <li key={outcome}><Check />{outcome}</li>)}</ul></section>
    {topicMap.size > 0 && <p className="interview-path-links"><a href="#interview-checklist" className="text-link">View the interview checklist</a> <Link className="text-link" to="/tracks">Browse the full curriculum</Link></p>}
    {hub.modules.map((module, moduleIndex) => <section className="competency-module" key={module.id}>
      <header><span>{String(moduleIndex + 1).padStart(2, "0")}</span><div><h2>{module.title}</h2><p>{module.summary}</p></div><strong>{module.progress.completed}/{module.progress.total}</strong></header>
      <div>{module.lessons?.map((lesson, lessonIndex) => <Link className="lesson-row" key={lesson.id} to={`/tracks/${lesson.track.slug}/lessons/${lesson.slug}`}>
        <span className={`lesson-index ${lesson.completed ? "done" : ""}`}>{lesson.completed ? <Check /> : String(lessonIndex + 1).padStart(2, "0")}</span>
        <div><strong>{lesson.title}</strong><small>{lesson.track.title}</small></div>{lesson.completed ? <span className="status-pill">Complete</span> : <Circle />}<ArrowRight />
      </Link>)}</div>
    </section>)}
    <InterviewTopicIndex topics={[...topicMap.values()]} emphasis={roles[hub.slug]} />
  </div>;
}
