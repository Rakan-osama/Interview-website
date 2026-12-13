import { useQuery } from "@tanstack/react-query";
import { ArrowRight, BookOpen, Search, CheckCircle2 } from "lucide-react";
import { useEffect } from "react";
import { Link, useLocation, useSearchParams } from "react-router-dom";
import type { Track } from "../../entities/curriculum";
import { apiRequest } from "../../shared/api/client";
import { difficulties, practiceCount, practiceUrl } from "./trackPractice";
import "./tracks.css";

type CatalogSection = NonNullable<Track["section"]> & { tracks: Track[] };

export default function CatalogPage() {
  const [params, setParams] = useSearchParams();
  const { hash } = useLocation();
  const search = params.get("q") ?? "";
  const subject = params.get("section") ?? "";
  const progress = params.get("progress") ?? "";
  const level = params.get("difficulty") ?? "";
  const change = (key: string, value: string) => {
    const next = new URLSearchParams(params);
    if (value) next.set(key, value);
    else next.delete(key);
    setParams(next, {replace:true});
  };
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
  const ordered = Array.from(sections.values()).sort((a,b) => a.position - b.position);
  const visible = ordered.filter(section => !subject || subject === section.slug)
    .map(section => ({
      ...section,
      tracks: section.tracks.filter(track => {
        const lessons = track.lessons.filter(l => !l.isTrackExam);
        const done = lessons.filter(l => l.completed).length;
        const status = done === 0 ? "new" : done === lessons.length ? "complete" : "active";
        if (progress && status !== progress) return false;
        const eligible = lessons.filter(l => !level || practiceCount([l], level));
        if (level && !eligible.length) return false;
        return [section.title, track.title, track.description, ...eligible.map(l => l.title)]
          .some(value => value?.toLowerCase().includes(term));
      }),
    })).filter(section => section.tracks.length);
  const all = data.flatMap(track => track.lessons);
  const exams = all.filter(l => l.isTrackExam).length;
  const results = visible.flatMap(s => s.tracks);
  const filtered = Boolean(term || subject || level || progress);
  return <div className="page curriculum-catalog">
    <header className="tracks-banner">
      <div><span>BACKEND LAB / CURRICULUM</span><h1>Learning tracks</h1>
        <p>{data.length} tracks · {all.length - exams} {all.length-exams===1?"lesson":"lessons"} · {exams} track {exams===1?"exam":"exams"}</p>
      </div>
      <Link to="/questions"><strong>{practiceCount(all).toLocaleString("en-US")}</strong> Practice questions <ArrowRight size={16}/></Link>
    </header>
    <div className="track-filters">
      <label>Find a topic<span><Search size={17} aria-hidden="true"/><input type="search" aria-label="Search tracks and lessons" value={search} onChange={e=>change("q",e.target.value)} placeholder="Search tracks and lessons"/></span></label>
      <label>Subject<select value={subject} onChange={e=>change("section",e.target.value)}><option value="">All subjects</option>
        {ordered.map(s=><option key={s.slug} value={s.slug}>{s.title}</option>)}</select></label>
      <label>Question difficulty<select value={level} onChange={e=>change("difficulty",e.target.value)}><option value="">All levels</option>
        {difficulties.map(d=><option key={d} value={d}>{d[0].toUpperCase()+d.slice(1)}</option>)}</select></label>
      <label>Lesson progress<select value={progress} onChange={e=>change("progress",e.target.value)}>
        <option value="">Any progress</option><option value="new">Not started</option><option value="active">In progress</option><option value="complete">All lessons done</option>
      </select></label>
    </div>
    <div className="track-results"><span role="status">{results.length} of {data.length} tracks · {practiceCount(results.flatMap(t=>t.lessons),level).toLocaleString("en-US")} {level} practice questions</span>
      {filtered && <button onClick={()=>setParams({}, {replace:true})}>Clear filters</button>}
    </div>
    {!subject && visible.length > 1 && <nav className="catalog-section-links" aria-label="Jump to a curriculum section">
      {visible.map(s=><a key={s.slug} href={"#section-"+s.slug}>{s.title}</a>)}
    </nav>}
    {visible.map(section => <section className="catalog-section" id={"section-"+section.slug} aria-labelledby={"heading-"+section.slug} key={section.slug}>
      <h2 id={"heading-"+section.slug}>{section.title} <small>{section.tracks.length}</small></h2>
      <div className="track-grid">{section.tracks.map(track => <TrackCard key={track.id} track={track} term={term} level={level} />)}</div>
    </section>)}
    {!results.length && <div className="empty-state">No tracks match these filters. Try another subject or difficulty.</div>}
  </div>;
}

function TrackCard({track, term, level}: {track: Track; term: string; level: string}) {
  const lessons = track.lessons.filter(l=>!l.isTrackExam);
  const exam = track.lessons.find(l=>l.isTrackExam);
  const completed = lessons.filter(l=>l.completed).length;
  const eligible = lessons.filter(l=>!level || practiceCount([l],level));
  const matches = term ? eligible.filter(l=>l.title.toLowerCase().includes(term)) : [];
  const preview = matches.length ? matches : eligible;
  const base = "/tracks/"+track.slug;
  const {search} = useLocation();
  const next = eligible.find(l=>!l.completed);
  return <article className="track-card">
    <div className="track-card-top"><span><BookOpen size={16}/> {lessons.length} {lessons.length===1?"lesson":"lessons"}{exam && " + exam"}</span>
      {exam && <Link to={base+"/lessons/"+exam.slug+"?tab=practice"}>Open exam ↗</Link>}
    </div>
    <h3><Link to={base} state={{catalogSearch:search}}>{track.title}</Link></h3>
    <p>{track.description}</p>
    <div className="track-samples">{preview.slice(0,3).map(l=><Link key={l.id} to={base+"/lessons/"+l.slug}>
      {l.completed ? <CheckCircle2 size={15}/> : <ArrowRight size={15}/>} {l.title}
    </Link>)}</div>
    <div className="track-meta"><span>{completed} of {lessons.length} complete</span>
      <Link to={practiceUrl("/questions",track.slug,level)}>{practiceCount(lessons,level)} {level} questions</Link>
    </div>
    <progress value={completed} max={Math.max(1,lessons.length)} aria-label={track.title+" lesson progress"}/>
    <footer><Link to={base} state={{catalogSearch:search}}>View track <ArrowRight size={16}/></Link>
      {next && completed>0 && <Link to={base+"/lessons/"+next.slug}>Continue</Link>}
      <Link to={practiceUrl("/interview-studio",track.slug,level)}>Interview</Link>
    </footer>
  </article>;
}
