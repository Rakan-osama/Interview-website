import { useQuery } from "@tanstack/react-query";
import { Check } from "lucide-react";
import { useState } from "react";
import { Link, Navigate, useLocation, useParams } from "react-router-dom";
import type { Lesson, Track } from "../../entities/curriculum";
import { apiRequest } from "../../shared/api/client";
import { LessonLearningStage } from "./LessonLearningStage";
import { PracticeStage } from "./PracticeStage";

type TrainingTab = "learn" | "practice";
export default function LessonPage() {
  const { trackSlug = "", lessonSlug = "" } = useParams();
  return <LessonExperience key={`${trackSlug}:${lessonSlug}`} trackSlug={trackSlug} lessonSlug={lessonSlug} />;
}

function LessonExperience({ trackSlug, lessonSlug }: { trackSlug: string; lessonSlug: string }) {
  const { search, hash } = useLocation();
  const [tab, setTab] = useState<TrainingTab>(() => new URLSearchParams(search).get("tab") === "practice" ? "practice" : "learn");
  const lessonQuery = useQuery({ queryKey: ["lesson", trackSlug, lessonSlug], queryFn: () => apiRequest<Lesson>(`/tracks/${trackSlug}/lessons/${lessonSlug}`) });
  const trackQuery = useQuery({ queryKey: ["track", trackSlug], queryFn: () => apiRequest<Track>(`/tracks/${trackSlug}`) });
  if (lessonQuery.isPending) return <div className="page-state">Loading the lesson…</div>;
  if (!lessonQuery.data) return <div className="page-state error">The lesson could not be found.</div>;
  const lesson = lessonQuery.data;
  if (lesson.canonicalPath && lesson.canonicalPath !== `/tracks/${trackSlug}/lessons/${lessonSlug}`) {
    return <Navigate to={`${lesson.canonicalPath}${search}${hash}`} replace />;
  }
  const reviewSection = (sectionId: string) => {
    setTab("learn");
    window.setTimeout(() => document.getElementById(sectionId)?.scrollIntoView({ behavior: "smooth", block: "start" }), 0);
  };
  return <div className="page training-page">
    <Link className="back-link" to={`/tracks/${trackSlug}`}>All lessons in {lesson.track.title}</Link>
    <header className="training-heading"><div><span className="eyebrow">{lesson.track.title}</span><h1>{lesson.title}</h1></div><span>{lesson.sortOrder + 1} / {trackQuery.data?.lessons.length ?? "…"}</span></header>
    <div className="training-layout"><LessonNavigation track={trackQuery.data} trackSlug={trackSlug} lessonSlug={lessonSlug} /><section className="training-panel"><TrainingTabs tab={tab} setTab={setTab} answersPath={`/tracks/${trackSlug}/lessons/${lessonSlug}/answers`} />{tab === "learn" && <LessonLearningStage lesson={lesson} startAnswer={() => setTab("practice")} />}{tab === "practice" && <PracticeStage lesson={lesson} reviewSection={reviewSection} />}</section></div>
  </div>;
}

function LessonNavigation({ track, trackSlug, lessonSlug }: { track?: Track; trackSlug: string; lessonSlug: string }) {
  return <aside className="training-parts"><strong>Lessons in this track</strong>{track?.lessons.map((item, index) => <Link className={item.slug === lessonSlug ? "active" : ""} key={item.id} to={`/tracks/${trackSlug}/lessons/${item.slug}${item.isTrackExam ? "?tab=practice" : ""}`}><span className={item.completed ? "completed" : ""}>{item.completed ? <Check size={14} /> : String(index + 1).padStart(2, "0")}</span><b>{item.title}</b></Link>)}</aside>;
}

function TrainingTabs({ tab, setTab, answersPath }: { tab: TrainingTab; setTab: (tab: TrainingTab) => void; answersPath: string }) {
  return <div className="training-tabs"><button className={tab === "learn" ? "active" : ""} onClick={() => setTab("learn")}><small>01</small> Learn</button><button className={tab === "practice" ? "active" : ""} onClick={() => setTab("practice")}><small>02</small> Practice</button><Link to={answersPath}><small>03</small> Answers</Link></div>;
}
