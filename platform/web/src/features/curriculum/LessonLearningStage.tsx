import { BookOpen, Check, Clipboard, ClipboardCheck, ExternalLink, Lightbulb } from "lucide-react";
import { useState } from "react";
import { Link } from "react-router-dom";
import type { Lesson, LessonLearningContent } from "../../entities/curriculum";
import { TechnicalDiagram } from "../../shared/components/TechnicalDiagram";
import { LessonDocumentSection as ContentSection, PracticeLinks } from "./LessonDocumentSection";
import { buildLessonDocumentOutline } from "./lessonDocumentOutline";
import { GuidedLessonView } from "./GuidedPhpLesson";
import { CodeExampleBlock } from "./PhpEditor";
import { InterviewChecklist } from "./InterviewChecklist";

export function LessonLearningStage({ lesson, startAnswer }: { lesson: Lesson; startAnswer: () => void }) {
  const { interviewTopics, interviewExamTopics } = lesson.learningContent;
  const checklist = Boolean(interviewTopics?.length || interviewExamTopics?.length) &&
    <InterviewChecklist topics={interviewTopics} examTopics={interviewExamTopics} startPractice={startAnswer} />;
  if (lesson.guidedLesson) return <div className="training-body lesson-learning guided-lesson-document">
    {checklist}
    <GuidedLessonView lesson={lesson.guidedLesson} content={lesson.learningContent} startExam={startAnswer} embedded
      overview={lesson.metadata && <section className="lesson-overview" aria-label="Learning goals and prerequisites">
        <span className="status-pill">{lesson.metadata.level}</span>
        <h2>What you will learn</h2><ul>{lesson.metadata.outcomes.map((outcome) => <li key={outcome}>{outcome}</li>)}</ul>
        {lesson.metadata.prerequisites.length > 0 && <><h3>Helpful prerequisites</h3><ul>{lesson.metadata.prerequisites.map((item) => <li key={item.id}><Link to={`/tracks/${item.trackSlug}/lessons/${item.slug}`}>{item.title}</Link></li>)}</ul></>}
      </section>}
      visuals={lesson.visuals.length > 0 ? <section className="lesson-block" aria-label="Technical diagrams"><h2>See the flow</h2>{lesson.visuals.map((visual) => <TechnicalDiagram key={visual.id} visual={visual} />)}</section> : undefined} />
    {lesson.learningContent.glossary.length > 0 && <section className="lesson-block"><h2>Key terms</h2><dl className="lesson-glossary">{lesson.learningContent.glossary.map((item) => <div key={item.term}><dt>{item.term}</dt><dd>{item.definition}</dd></div>)}</dl></section>}
    {lesson.concepts.length > 0 && <section className="lesson-block"><h2>Related concepts</h2><ul>{lesson.concepts.map((item) => <li key={item.slug}><Link to={`/concepts/${item.slug}`}>{item.title}</Link></li>)}</ul></section>}
  </div>;
  const content = lesson.learningContent;
  const sections = buildLessonDocumentOutline(content, {
    hasVisuals: lesson.visuals.length > 0,
    hasConcepts: lesson.concepts.length > 0,
  });

  return <article className="training-body lesson-learning documentation-lesson">
    <div className="lesson-reading-meta"><span className="status-pill">Documentation lesson</span><span>{content.readingMinutes} minute read</span><span>{content.depth === "full" ? "Core to Staff" : "Focused brief"}</span></div>
    <h2>{lesson.title}</h2>
    <nav className="lesson-toc" aria-label="On this page"><strong>On this page</strong><ol>{sections.map(({ id, label }) => <li key={id}><a href={`#${id}`}>{label}</a></li>)}</ol></nav>

    {checklist}

    <ContentSection id="overview" label="In one minute" title={`Why ${lesson.title} matters`}>
      <p>{content.overview.summary}</p>
      <div className="objective-block"><span className="target-icon">1</span><div><strong>Learning outcome</strong><p>{content.overview.learningOutcome}</p></div></div>
      <p><strong>Why it matters:</strong> {content.overview.whyItMatters}</p>
    </ContentSection>

    <ContentSection id="focus" label="What you must understand" title="The important ideas to focus on">
      <div className="focus-point-grid">{content.focusPoints.map((point) => <article key={point.id}><h4>{point.title}</h4><p>{point.explanation}</p><PracticeLinks slugs={point.relatedQuestionSlugs} /></article>)}</div>
    </ContentSection>

    {content.sections.map((section) => <ContentSection id={section.id} key={section.id} label={`${section.level} · ${section.kind}`} title={section.title}>
      {section.paragraphs.map((paragraph, index) => <p key={`${section.id}-p-${index}`}>{paragraph}</p>)}
      {!!section.bullets.length && <ul className="concept-list">{section.bullets.map((item) => <li key={item}>{item}</li>)}</ul>}
      <PracticeLinks slugs={section.relatedQuestionSlugs} />
    </ContentSection>)}

    <ContentSection id="artifact" label="Code or engineering artifact" title="Inspect a concrete representation">
      {content.artifacts.map((artifact, index) => <ArtifactCard artifact={artifact} key={`${artifact.label}-${index}`} />)}
    </ContentSection>

    <ContentSection id="checks" label="Check your understanding" title="Four focused questions">
      <div className="quick-checks">{content.quickChecks.map((check, index) => <QuickCheck check={check} number={index + 1} key={check.id} />)}</div>
    </ContentSection>

    <ContentSection id="deep-dive" label="Optional Staff-level depth" title="Scale, trade-offs, and incident reasoning">
      <div className="deep-dives">{content.deepDives.map((item) => <details key={item.id}><summary>{item.title}</summary><div>{item.paragraphs.map((paragraph, index) => <p key={`${item.id}-${index}`}>{paragraph}</p>)}<ul>{item.tradeOffs.map((tradeOff) => <li key={tradeOff}>{tradeOff}</li>)}</ul><PracticeLinks slugs={item.relatedQuestionSlugs} /></div></details>)}</div>
    </ContentSection>

    {!!lesson.visuals.length && <ContentSection id="visuals" label="Technical visual" title={`See the ${lesson.title} flow and boundaries`}>{lesson.visuals.map((visual) => <TechnicalDiagram key={visual.id} visual={visual} />)}</ContentSection>}

    <ContentSection id="glossary" label="Key terms" title="Reference vocabulary">
      <dl className="lesson-glossary">{content.glossary.map((item) => <div key={item.term}><dt>{item.term}</dt><dd>{item.definition}</dd></div>)}</dl>
    </ContentSection>

    <ContentSection id="practice" label="Progressive practice" title="How this explanation connects to practice">
      <p className="question-text">The practice set starts with the core guarantee, then tests evidence, artifact review, feature design, and production response. Each section above links to the question it prepares you to answer.</p>
      <ol className="answer-points">{lesson.questionBrief.requirements.map((item) => <li key={item.id}><Check /><div><strong>{item.title}</strong><p>{item.explanation}</p></div></li>)}</ol>
    </ContentSection>

    {lesson.concepts.length > 0 && <ContentSection id="related-concepts" label="Related library references" title="Optional concepts for deeper study"><div className="related-concepts">{lesson.concepts.map((item) => <Link to={`/concepts/${item.slug}`} key={item.slug}><span>{item.group}</span><strong>{item.title}</strong><p>{item.intro}</p></Link>)}</div></ContentSection>}
    <ContentSection id="sources" label="Primary sources and version notes" title="Verify the lesson in authoritative documentation"><div className="lesson-sources">{content.sources.map((source) => <a href={source.url} target="_blank" rel="noreferrer" key={source.url}><BookOpen /><div><span>{source.publisher}</span><strong>{source.title}</strong><p>{[source.applicableVersion, source.sectionLocator, source.reviewedAt && `Reviewed ${source.reviewedAt}`].filter(Boolean).join(" - ")}</p></div><ExternalLink /></a>)}</div></ContentSection>

    <aside className="ready-callout"><Lightbulb /><div><strong>Ready to apply it?</strong><p>Use the linked sections when you need evidence, but answer the exact scenario in your own words.</p></div></aside>
    <button className="button" onClick={startAnswer}>Start the practice set</button>
  </article>;
}

function ArtifactCard({ artifact }: { artifact: LessonLearningContent["artifacts"][number] }) {
  const [copied, setCopied] = useState(false);
  const copy = async () => {
    await navigator.clipboard.writeText(artifact.content);
    setCopied(true);
    window.setTimeout(() => setCopied(false), 1500);
  };
  return <article className="documentation-artifact">
    <header><div><span>{artifact.kind} · {artifact.language}</span><h4>{artifact.label}</h4></div><button type="button" className="copy-code" onClick={() => void copy()} aria-label={`Copy ${artifact.label}`}>{copied ? <ClipboardCheck /> : <Clipboard />}{copied ? "Copied" : "Copy"}</button></header>
    <p>{artifact.purpose}</p>
    {!!artifact.assumptions.length && <aside><strong>Assumptions</strong><ul>{artifact.assumptions.map((item) => <li key={item}>{item}</li>)}</ul></aside>}
    <CodeExampleBlock code={artifact.content} language={artifact.language} label={artifact.label} />
    <h5>Walkthrough</h5><ol>{artifact.walkthrough.map((step) => <li key={step}>{step}</li>)}</ol>
    <p><strong>Expected result:</strong> {artifact.expectedResult}</p>
    <PracticeLinks slugs={artifact.relatedQuestionSlugs} />
  </article>;
}

function QuickCheck({ check, number }: { check: LessonLearningContent["quickChecks"][number]; number: number }) {
  const [open, setOpen] = useState(false);
  return <article className={open ? "open" : ""}>
    <span>Check {number}</span><h4>{check.question}</h4>
    <button type="button" className="reveal-answer" aria-expanded={open} aria-controls={`${check.id}-answer`} onClick={() => setOpen((value) => !value)}>{open ? "Hide answer" : "Reveal answer"}</button>
    <div id={`${check.id}-answer`} hidden={!open}><p>{check.answer}</p><PracticeLinks slugs={check.relatedQuestionSlugs} /></div>
  </article>;
}
