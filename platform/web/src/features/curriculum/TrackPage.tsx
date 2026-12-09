import { useQuery } from "@tanstack/react-query";
import { ArrowRight, Check, Circle } from "lucide-react";
import { Link, Navigate, useLocation, useParams } from "react-router-dom";
import type { InterviewTopicLink, Track } from "../../entities/curriculum";
import { apiRequest } from "../../shared/api/client";
import { CodeExampleBlock } from "./PhpEditor";
import { InterviewTopicIndex } from "./InterviewChecklist";

export default function TrackPage() {
  const { trackSlug } = useParams();
  const { search, hash, state } = useLocation();
  const query = useQuery({ queryKey: ["track", trackSlug], queryFn: () => apiRequest<Track>(`/tracks/${trackSlug}`) });
  if (query.isPending) return <div className="page-state">Loading the track…</div>;
  if (!query.data) return <div className="page-state error">The track could not be found.</div>;
  const track = query.data;
  if (track.slug !== trackSlug) return <Navigate to={`/tracks/${track.slug}${search}${hash}`} replace />;
  const lessons = track.lessons.filter((lesson) => !lesson.isTrackExam);
  const exam = track.lessons.find((lesson) => lesson.isTrackExam);
  const completed = lessons.filter((lesson) => lesson.completed).length;
  const next = lessons.find((lesson) => !lesson.completed);
  const groups = new Map<string, typeof lessons>();
  for (const lesson of lessons) {
    const key = lesson.group || "Lessons";
    const group = groups.get(key) ?? [];
    group.push(lesson);
    groups.set(key, group);
  }
  const focused = ["oop-solid-1", "solid-principles", "design-patterns-7"].includes(track.slug);
  const archived = (state as { archived?: { title: string; historyPath: string | null; studyTopic?: InterviewTopicLink | null } } | null)?.archived;
  const interviewTopics = lessons.flatMap((lesson) => (lesson.interviewTopics ?? []).map((topic) => ({
    ...topic, href: "/tracks/" + track.slug + "/lessons/" + lesson.slug + "#" + topic.id,
  })));
  return <div className="page"><Link className="back-link" to="/tracks">All learning tracks</Link>
    <header className="track-header"><div>{track.section && <Link className="eyebrow" to={`/tracks#section-${track.section.slug}`}>{track.section.title}</Link>}<h1>{track.title}</h1><p>{track.description}</p></div><div className="track-score"><strong>{completed}/{lessons.length}</strong><span>lessons complete</span></div></header>
    {interviewTopics.length > 0 && <p><a className="text-link" href="#interview-checklist">View the interview checklist</a></p>}
    {archived && <p role="status">{archived.title} was archived when this track was consolidated. {archived.studyTopic && <Link className="text-link" to={archived.studyTopic.href}>Study {archived.studyTopic.title}</Link>} {archived.historyPath && <Link to={archived.historyPath}>Open saved work</Link>}</p>}
    {next && <section className="lesson-block">
      <h2>{completed ? "Continue this track" : "Start here"}</h2>
      <p>{next.objective}</p>
      <Link className="button secondary" to={`/tracks/${track.slug}/lessons/${next.slug}`}>{next.title} <ArrowRight size={16} /></Link>
    </section>}
    {[...groups].map(([group, items]) => <section className="lesson-sequence" key={group}><h2>{group}</h2>{items.map((lesson) => <Link key={lesson.id} to={`/tracks/${track.slug}/lessons/${lesson.slug}`} className="lesson-row"><span className={`lesson-index ${lesson.completed ? "done" : ""}`}>{lesson.completed ? <Check size={17} /> : String(lesson.sortOrder + 1).padStart(2, "0")}</span><div><strong>{lesson.title}</strong><small>{lesson.objective}</small></div>{lesson.completed ? <span className="status-pill">Complete</span> : <Circle size={15} />}<ArrowRight size={18} /></Link>)}</section>)}
    {!focused && track.projectCase && <section className="lesson-sequence">
      <h2>Apply this track</h2>
      <article className="lesson-block">
        <h3>{track.projectCase.title}</h3>
        <p>{track.projectCase.constraint}</p>
        <p><strong>Failure to watch for</strong> {track.projectCase.failure}</p>
        <CodeExampleBlock code={track.projectCase.code} language={track.projectCase.language ?? "php"} label={track.projectCase.title} />
        {track.projectCase.expected && <p><strong>Expected outcome</strong> {track.projectCase.expected}</p>}
        <p><strong>How to verify</strong> {track.projectCase.verification}</p>
        <small>{track.projectCase.source}</small>{track.projectCase.projectSlug && <p><Link to={`/projects/${track.projectCase.projectSlug}`}>Open the related applied project</Link></p>}
      </article>
    </section>}
    {exam && <section className="lesson-sequence">
      <h2>{focused ? "Final interview exam" : "Track exam"}</h2>
      {interviewTopics.length > 0 && <Link className="text-link" to={"/tracks/" + track.slug + "/lessons/" + exam.slug + "#interview-checklist"}>Review topics before the exam</Link>}
      <Link to={`/tracks/${track.slug}/lessons/${exam.slug}?tab=practice`} className="lesson-row">
        <span className={`lesson-index ${exam.completed ? "done" : ""}`}>{exam.completed ? <Check size={17} /> : <Circle size={15} />}</span>
        <div><strong>{exam.title}</strong><small>{exam.examQuestionCount
          ? `${exam.examQuestionCount} questions · code review and written responses` : "Multiple-choice and written responses"}</small></div>
        {exam.completed && <span className="status-pill">Complete</span>}
        <ArrowRight size={18} />
      </Link>
    </section>}
    <InterviewTopicIndex topics={interviewTopics} />
  </div>;
}
