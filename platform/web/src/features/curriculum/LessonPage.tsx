import { useQuery } from "@tanstack/react-query";
import { Check } from "lucide-react";
import { useState } from "react";
import { Link, Navigate, useLocation, useParams } from "react-router-dom";
import type { Lesson, Track } from "../../entities/curriculum";
import { apiRequest } from "../../shared/api/client";
import { LessonLearningStage } from "./LessonLearningStage";
import { PracticeStage } from "./PracticeStage";
import { AddToPlan } from "../planner/AddToPlan";

type TrainingTab = "learn" | "practice";
export default function LessonPage() {
  const { trackSlug = "", lessonSlug = "" } = useParams();
  return <LessonExperience key={`${trackSlug}:${lessonSlug}`} trackSlug={trackSlug} lessonSlug={lessonSlug} />;
}

function LessonExperience({ trackSlug, lessonSlug }: { trackSlug: string; lessonSlug: string }) {
  const { search, hash, state } = useLocation();
  const params = new URLSearchParams(search);
  const history = params.get("history") === "1";
  const attempt = params.get("attempt") ?? undefined;
  const [tab, setTab] = useState<TrainingTab>(() => new URLSearchParams(search).get("tab") === "practice" ? "practice" : "learn");
  const lessonQuery = useQuery({ queryKey: ["lesson", trackSlug, lessonSlug, history], queryFn: () => apiRequest<Lesson>(`/tracks/${trackSlug}/lessons/${lessonSlug}${history ? "?history=1" : ""}`) });
  const trackQuery = useQuery({ queryKey: ["track", trackSlug], queryFn: () => apiRequest<Track>(`/tracks/${trackSlug}`) });
  if (lessonQuery.isPending) return <div className="page-state">Loading the lesson…</div>;
  if (!lessonQuery.data) return <div className="page-state error">The lesson could not be found.</div>;
  const lesson = lessonQuery.data;
  if (lesson.canonicalPath && lesson.canonicalPath !== `/tracks/${trackSlug}/lessons/${lessonSlug}`) {
    return <Navigate to={`${lesson.canonicalPath}${search}${hash}`} state={{ retiredFrom: lesson.retiredFrom }} replace />;
  }
  if (lesson.archive && !history) return <Navigate to={`/tracks/${lesson.archive.trackSlug}`} state={{
    archived: { title: lesson.title, studyTopic: lesson.archive.studyTopic, historyPath: lesson.archive.hasPractice || lesson.learnerState.answer.trim() ? `${lesson.canonicalPath}?history=1` : null },
  }} replace />;
  if (lesson.archive) return <div className="page training-page">
    <Link className="back-link" to={`/tracks/${lesson.archive.trackSlug}`}>Open the current track</Link>
    <h1>{lesson.title}</h1><p>This lesson was archived when the track was consolidated.</p>
    {lesson.archive.studyTopic && <p><Link className="text-link" to={lesson.archive.studyTopic.href}>Study {lesson.archive.studyTopic.title}</Link></p>}
    {lesson.learnerState.answer.trim() && <section className="lesson-overview">
      <h2>Saved lesson answer</h2><p className="archived-lesson-answer" dir="auto">{lesson.learnerState.answer}</p>
    </section>}
    {lesson.archive.hasPractice && <PracticeStage lesson={lesson} initialAttempt={attempt} reviewSection={() => undefined} />}
  </div>;
  const merged = (state as { retiredFrom?: Lesson["retiredFrom"] } | null)?.retiredFrom ?? lesson.retiredFrom;
  const reviewSection = (sectionId: string) => {
    setTab("learn");
    window.setTimeout(() => (document.getElementById(sectionId) ?? document.getElementById("core-idea"))?.scrollIntoView({ behavior: "smooth", block: "start" }), 0);
  };
  return <div className="page training-page">
    <Link className="back-link" to={`/tracks/${trackSlug}`}>All lessons in {lesson.track.title}</Link>
    <header className="training-heading"><div><span className="eyebrow">{lesson.track.title}</span><h1>{lesson.title}</h1></div><Link className="text-link" to={"/questions?q="+encodeURIComponent(lesson.title)}>Interview questions</Link><AddToPlan source={{ kind: "lesson", lessonId: lesson.id }} /></header>
    {merged && <p className="lesson-merge-note">{merged.title} was merged into this lesson. {merged.studyTopic && <Link className="text-link" to={merged.studyTopic.href}>Study {merged.studyTopic.title}</Link>} {merged.historyPath && <Link to={merged.historyPath}>Open saved work</Link>}</p>}
    <div className="training-layout"><LessonNavigation track={trackQuery.data} trackSlug={trackSlug} lessonSlug={lessonSlug} /><section className="training-panel"><TrainingTabs tab={tab} setTab={setTab} answersPath={`/tracks/${trackSlug}/lessons/${lessonSlug}/answers`} />{tab === "learn" && <LessonLearningStage lesson={lesson} startAnswer={() => setTab("practice")} />}{tab === "practice" && <PracticeStage key={attempt} lesson={lesson} initialAttempt={attempt} reviewSection={reviewSection} />}</section></div>
  </div>;
}

function LessonNavigation({ track, trackSlug, lessonSlug }: { track?: Track; trackSlug: string; lessonSlug: string }) {
  return <aside className="training-parts"><strong>Lessons in this track</strong>{track?.lessons.map((item, index) => <Link className={item.slug === lessonSlug ? "active" : ""} key={item.id} to={`/tracks/${trackSlug}/lessons/${item.slug}${item.isTrackExam ? "?tab=practice" : ""}`}><span className={item.completed ? "completed" : ""}>{item.completed ? <Check size={14} /> : String(index + 1).padStart(2, "0")}</span><b>{item.title}</b></Link>)}</aside>;
}

function TrainingTabs({ tab, setTab, answersPath }: { tab: TrainingTab; setTab: (tab: TrainingTab) => void; answersPath: string }) {
  return <div className="training-tabs"><button className={tab === "learn" ? "active" : ""} onClick={() => setTab("learn")}><small>01</small> Learn</button><button className={tab === "practice" ? "active" : ""} onClick={() => setTab("practice")}><small>02</small> Practice</button><Link to={answersPath}><small>03</small> Answers</Link></div>;
}
