import { useState } from "react";
import { difficulties, practiceCount, practiceUrl } from "./trackPractice";
import "./tracks.css";
import { useQuery } from "@tanstack/react-query";
import { ArrowRight, Check, Circle } from "lucide-react";
import { Link, Navigate, useLocation, useParams } from "react-router-dom";
import type { InterviewTopicLink, Track } from "../../entities/curriculum";
import { apiRequest } from "../../shared/api/client";
import { CodeExampleBlock } from "./PhpEditor";
import { InterviewTopicIndex } from "./InterviewChecklist";

export default function TrackPage() {
  const [filter, setFilter] = useState("");
  const [level, setLevel] = useState("");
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
  const visible = lessons.filter(lesson => (!level || practiceCount([lesson],level) > 0)
    && [lesson.title,lesson.objective,...(lesson.interviewTopics ?? []).map(topic=>topic.title)]
      .some(text=>text.toLowerCase().includes(filter.trim().toLowerCase())));
  for (const lesson of visible) {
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
  const catalogSearch = (state as { catalogSearch?: string } | null)?.catalogSearch ?? "";
  return <div className="page track-detail"><Link className="back-link" to={"/tracks"+catalogSearch}>All learning tracks</Link>
    <header className="tracks-banner"><div>{track.section && <Link to={"/tracks#section-"+track.section.slug}>{track.section.title}</Link>}
      <h1>{track.title}</h1><p>{track.description}</p>
      <div className="track-actions">
        {next && <Link to={"/tracks/"+track.slug+"/lessons/"+next.slug}>{completed ? "Continue" : "Start learning"} <ArrowRight size={16}/></Link>}
        <Link to={practiceUrl("/questions",track.slug,level)}>{practiceCount(lessons, level)} {level} questions</Link>
        <Link to={practiceUrl("/interview-studio",track.slug,level)+"&mode=sealed"}>Mock interview</Link>
      </div></div>
      <div className="track-completion"><strong>{completed}/{lessons.length}</strong> lessons complete
        <progress value={completed} max={Math.max(lessons.length,1)} aria-label="Lessons completed" />
      </div>
    </header>
    <nav className="track-jumps" aria-label="Track activities">
      <a href="#lessons">Lessons</a>
      {exam && <a href="#track-exam">Track exam · {exam.examQuestionCount} questions</a>}
      {interviewTopics.length > 0 && <a href="#interview-checklist">Interview checklist · {interviewTopics.length} topics</a>}
      {track.projectCase && <a href="#applied-case">Applied case</a>}
    </nav>
    {archived && <p role="status">{archived.title} was archived when this track was consolidated. {archived.studyTopic && <Link className="text-link" to={archived.studyTopic.href}>Study {archived.studyTopic.title}</Link>} {archived.historyPath && <Link to={archived.historyPath}>Open saved work</Link>}</p>}
    <div className="track-filters" id="lessons">
      <label>Find a lesson<input type="search" value={filter} placeholder="Search lessons and interview topics" onChange={e=>setFilter(e.target.value)}/></label>
      <label>Practice difficulty<select value={level} onChange={e=>setLevel(e.target.value)}>
        <option value="">All questions</option>
        {difficulties.filter(d=>practiceCount(lessons,d)>0).map(d=><option key={d} value={d}>{d} ({practiceCount(lessons,d)})</option>)}
      </select></label>
    </div>
    {!visible.length && <p role="status">No lessons match. <button onClick={()=>{setFilter("");setLevel("")}}>Clear filters</button></p>}
    {[...groups].map(([group, items]) => <section className="lesson-sequence" key={group}><h2>{group}</h2>{items.map((lesson) => <Link key={lesson.id} to={`/tracks/${track.slug}/lessons/${lesson.slug}`} className="lesson-row"><span className={`lesson-index ${lesson.completed ? "done" : ""}`}>{lesson.completed ? <Check size={17} /> : String(lesson.sortOrder + 1).padStart(2, "0")}</span><div><strong>{lesson.title}</strong><small>{lesson.objective}</small><span className="lesson-evidence">{lesson.questionVersion && <>Set v{lesson.questionVersion} · </>}{practiceCount([lesson],level)} {level} practice questions{lesson.interviewTopics?.length ? " · "+lesson.interviewTopics.length+" interview topics" : ""}</span></div>{lesson.completed ? <span className="status-pill">Complete</span> : <Circle size={15} />}<ArrowRight size={18} /></Link>)}</section>)}
    {track.projectCase && <section id="applied-case" className="lesson-sequence">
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
    {exam && <section id="track-exam" className="lesson-sequence">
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
