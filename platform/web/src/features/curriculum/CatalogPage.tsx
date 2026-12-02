import { useQuery } from "@tanstack/react-query";
import { ArrowRight, BookOpen, Search } from "lucide-react";
import { useEffect, useState } from "react";
import { Link, useLocation } from "react-router-dom";
import type { Track } from "../../entities/curriculum";
import { apiRequest } from "../../shared/api/client";

type CatalogSection = NonNullable<Track["section"]> & { tracks: Track[] };

export default function CatalogPage() {
  const [search, setSearch] = useState("");
  const { hash } = useLocation();
  const { data = [], isPending, isError } = useQuery({
    queryKey: ["tracks"],
    queryFn: () => apiRequest<Track[]>("/tracks"),
  });
  useEffect(() => {
    if (isPending || !hash.startsWith("#section-")) return;
    document.getElementById(hash.slice(1))?.scrollIntoView();
  }, [hash, isPending]);
  if (isPending) return <div className="page-state">Loading learning tracks…</div>;
  if (isError) return <div className="page-state error">The learning tracks could not be loaded.</div>;

  const sections = new Map<string, CatalogSection>();
  for (const track of data) {
    const section = track.section ?? { slug: "additional", title: "Additional Tracks", position: Number.MAX_SAFE_INTEGER };
    const current = sections.get(section.slug) ?? { ...section, tracks: [] };
    current.tracks.push(track);
    sections.set(section.slug, current);
  }
  const term = search.trim().toLowerCase();
  const visible = Array.from(sections.values())
    .sort((first, second) => first.position - second.position)
    .map((section) => ({
      ...section,
      tracks: section.tracks.filter((track) => [
        section.title, track.title, track.description, ...track.lessons.map((lesson) => lesson.title),
      ].join(" ").toLowerCase().includes(term)),
    }))
    .filter((section) => section.tracks.length > 0);
  const allLessons = data.flatMap((track) => track.lessons);
  const examCount = allLessons.filter((lesson) => lesson.isTrackExam).length;

  return <main className="page curriculum-catalog">
    <header className="catalog-heading">
      <div>
        <h1>Learning tracks</h1>
        <p>{data.length} tracks · {allLessons.length - examCount} lessons{examCount > 0 && ` · ${examCount} track exams`}</p>
      </div>
      <label className="catalog-search">
        <Search size={18} aria-hidden="true" />
        <input type="search" aria-label="Search tracks and lessons" value={search} onChange={(event) => setSearch(event.target.value)} placeholder="Search tracks and lessons" />
      </label>
    </header>
    {visible.length > 0 && <nav className="catalog-section-links" aria-label="Jump to a curriculum section">
      {visible.map((section) => <a key={section.slug} href={`#section-${section.slug}`}>{section.title}</a>)}
    </nav>}
    {visible.map((section) => <section className="catalog-section" id={`section-${section.slug}`} aria-labelledby={`heading-${section.slug}`} key={section.slug}>
      <h2 id={`heading-${section.slug}`}>{section.title}</h2>
      <div className="track-grid">{section.tracks.map((track) => <TrackCard track={track} key={track.id} />)}</div>
    </section>)}
    {!visible.length && <div className="empty-state" role="status">No tracks match your search.</div>}
  </main>;
}

function TrackCard({ track }: { track: Track }) {
  const lessons = track.lessons.filter((lesson) => !lesson.isTrackExam);
  const exam = track.lessons.find((lesson) => lesson.isTrackExam);
  const completed = lessons.filter((lesson) => lesson.completed).length;
  return <article className="track-card">
    <span className="track-icon" aria-hidden="true"><BookOpen /></span>
    <h3>{track.title}</h3>
    <p>{track.description}</p>
    <div className="track-meta">
      <span>{lessons.length} {lessons.length === 1 ? "lesson" : "lessons"}{exam && " + exam"}</span>
      <span>{completed ? `${completed}/${lessons.length} complete` : "Not started"}</span>
    </div>
    <div className="progress-bar" aria-hidden="true"><span style={{ width: `${completed / Math.max(lessons.length, 1) * 100}%` }} /></div>
    <Link className="card-link" to={`/tracks/${track.slug}`}>View track <ArrowRight size={17} /></Link>
  </article>;
}
