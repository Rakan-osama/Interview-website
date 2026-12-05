import { useQuery } from "@tanstack/react-query";
import { ArrowRight, Check, Circle } from "lucide-react";
import { Link, Navigate, useLocation, useParams } from "react-router-dom";
import type { Track } from "../../entities/curriculum";
import { apiRequest } from "../../shared/api/client";
import { CodeExampleBlock } from "./PhpEditor";

export default function TrackPage() {
  const { trackSlug } = useParams();
  const { search, hash } = useLocation();
  const query = useQuery({ queryKey: ["track", trackSlug], queryFn: () => apiRequest<Track>(`/tracks/${trackSlug}`) });
  if (query.isPending) return <div className="page-state">Loading the track…</div>;
  if (!query.data) return <div className="page-state error">The track could not be found.</div>;
  const track = query.data;
  if (track.slug !== trackSlug) return <Navigate to={`/tracks/${track.slug}${search}${hash}`} replace />;
  const lessons = track.lessons.filter((lesson) => !lesson.isTrackExam);
  const exam = track.lessons.find((lesson) => lesson.isTrackExam);
  const completed = lessons.filter((lesson) => lesson.completed).length;
  return <div className="page"><Link className="back-link" to="/tracks">All learning tracks</Link>
    <header className="track-header"><div>{track.section && <Link className="eyebrow" to={`/tracks#section-${track.section.slug}`}>{track.section.title}</Link>}<h1>{track.title}</h1><p>{track.description}</p></div><div className="track-score"><strong>{completed}/{lessons.length}</strong><span>lessons complete</span></div></header>
    <section className="lesson-sequence"><h2>Lessons in this track</h2>{lessons.map((lesson, index) => <Link key={lesson.id} to={`/tracks/${track.slug}/lessons/${lesson.slug}`} className="lesson-row"><span className={`lesson-index ${lesson.completed ? "done" : ""}`}>{lesson.completed ? <Check size={17} /> : String(index + 1).padStart(2, "0")}</span><div><strong>{lesson.title}</strong><small>{lesson.objective}</small></div>{lesson.completed ? <span className="status-pill">Complete</span> : <Circle size={15} />}<ArrowRight size={18} /></Link>)}</section>
    {track.projectCase && <section className="lesson-sequence">
      <h2>Advanced project case</h2>
      <article className="lesson-block">
        <h3>{track.projectCase.title}</h3>
        <p>{track.projectCase.constraint}</p>
        <p><strong>Failure to watch for</strong> {track.projectCase.failure}</p>
        <CodeExampleBlock code={track.projectCase.code} language="php" label={track.projectCase.title} />
        <p><strong>How to verify</strong> {track.projectCase.verification}</p>
        <small>{track.projectCase.source}</small>
      </article>
    </section>}
    {exam && <section className="lesson-sequence">
      <h2>Track exam</h2>
      <Link to={`/tracks/${track.slug}/lessons/${exam.slug}?tab=practice`} className="lesson-row">
        <span className={`lesson-index ${exam.completed ? "done" : ""}`}>{exam.completed ? <Check size={17} /> : <Circle size={15} />}</span>
        <div><strong>{exam.title}</strong><small>Four multiple-choice questions and two written responses</small></div>
        {exam.completed && <span className="status-pill">Complete</span>}
        <ArrowRight size={18} />
      </Link>
    </section>}
  </div>;
}
