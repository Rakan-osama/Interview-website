import { useQuery } from "@tanstack/react-query";
import { Link, useLocation, useParams } from "react-router-dom";
import { apiRequest } from "../../shared/api/client";
import { StructuredContent } from "../../shared/components/StructuredContent";
import { TechnicalDiagram } from "../../shared/components/TechnicalDiagram";
import type { LessonVisual } from "../../entities/curriculum";
import { ConceptReader, type ConceptDetail } from "./ConceptReader";

type Detail = { title: string; group?: string; content?: unknown; references?: ConceptDetail["references"]; summary?: string; domain?: string; sections?: Array<{ id: string; type: string; title?: string; content: unknown }>; visuals?: LessonVisual[]; projectSlug?: string };
export default function LibraryDetailPage() {
  const { slug } = useParams();
  const root = useLocation().pathname.startsWith("/guides") ? "guides" : "concepts";
  const query = useQuery({ queryKey: [root, slug], queryFn: () => apiRequest<Detail>(`/${root}/${slug}`) });
  if (query.isPending) return <div className="page-state">Loading content…</div>;
  if (!query.data) return <div className="page-state error">The requested content could not be found.</div>;
  const detail = query.data;
  if (root === "concepts") return <ConceptReader detail={detail as ConceptDetail} />;
  return <article className="page library-reader">
    <Link className="back-link" to={`/${root}`}>Back to the library</Link>
    <header><span className="eyebrow">{detail.domain ?? "Feature design guide"}</span><h1>{detail.title}</h1>{detail.summary && <p>{detail.summary}</p>}</header>
    {detail.visuals?.filter((visual) => visual.kind === "architecture").map((visual) => <TechnicalDiagram key={visual.id} visual={visual} />)}
    {detail.content != null && <section className="reader-section"><StructuredContent value={detail.content} /></section>}
    {detail.sections?.map((section) => <section className="reader-section" key={section.id}>
      <h2>{section.title ?? section.type}</h2><StructuredContent value={section.content} />
      {detail.visuals?.filter((visual) => (visual.kind === "state-machine" && section.type === "flow") || (visual.kind === "comparison" && section.type === "failures"))
        .map((visual) => <TechnicalDiagram key={visual.id} visual={visual} />)}
    </section>)}
    {detail.projectSlug && <p><Link className="button" to={`/projects/${detail.projectSlug}`}>Open the wallet and payments project</Link></p>}
    {!!detail.references?.length && <section className="reader-section"><h2>References</h2><ul>{detail.references.map(({ title, url }) =>
      <li key={url}><a href={url} target="_blank" rel="noreferrer">{title}</a></li>)}</ul></section>}
  </article>;
}
