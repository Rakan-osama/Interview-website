import { useEffect } from "react";
import { Link, useLocation } from "react-router-dom";
import type { InterviewLevel, InterviewTopic, InterviewTopicHeading, InterviewTopicLink } from "../../entities/curriculum";
import { CodeExampleBlock } from "./PhpEditor";
import "./interview-checklist.css";

export const interviewLevels: Record<InterviewLevel, string> = {
  junior: "Junior", "mid-level": "Mid-level", senior: "Senior",
};

const levels = Object.keys(interviewLevels) as InterviewLevel[];

export function useInterviewAnchor() {
  const { hash } = useLocation();
  useEffect(() => {
    if (!hash.startsWith("#interview-")) return;
    const frame = requestAnimationFrame(() => document.getElementById(hash.slice(1))?.scrollIntoView({ block: "start" }));
    return () => cancelAnimationFrame(frame);
  }, [hash]);
}

export function InterviewChecklist({ topics = [], examTopics = [], startPractice }: {
  topics?: InterviewTopic[];
  examTopics?: InterviewTopicLink[];
  startPractice: () => void;
}) {
  useInterviewAnchor();
  if (examTopics.length) return <section className="lesson-block interview-checklist" id="interview-checklist">
    <h2>Topics to review before the exam</h2>
    <ul>{examTopics.map((topic) => <li key={topic.id}><Link className="text-link" to={topic.href}>{topic.title}</Link></li>)}</ul>
    <button type="button" className="button secondary" onClick={startPractice}>Open exam</button>
  </section>;
  if (!topics.length) return null;

  const jumpTopics = topics.filter((topic) => !topic.practice && !topic.id.endsWith("-core"));
  return <section className="lesson-block interview-checklist" id="interview-checklist">
    <h2>Interview checklist</h2>
    {jumpTopics.length > 6 && <nav className="interview-jump" aria-label="Jump to an interview topic">
      <h3>Quick revision</h3>
      <ul>{jumpTopics.map((topic) =>
        <li key={topic.id}><a className="text-link" href={"#" + topic.id}>{topic.title}</a></li>)}</ul>
    </nav>}
    {levels.map((level) => {
      const items = topics.filter((topic) => topic.level === level);
      return items.length > 0 && <section key={level} className="interview-level" aria-label={interviewLevels[level]}>
        <h3>{interviewLevels[level]}</h3>
        <ul className="interview-topics">{items.map((topic) =>
          <li key={topic.id} id={topic.id} className="interview-topic">
            <h4>{topic.title}</h4>
            <p>{topic.summary}</p>
            {!!(topic.details?.length || topic.table || topic.example) && <details className="lesson-disclosure">
              <summary>Explanation and examples</summary>
              <div className="lesson-disclosure-body">
                {topic.details?.map((paragraph) => <p key={paragraph}>{paragraph}</p>)}
                {topic.table && <div className="interview-table" tabIndex={0} role="region" aria-label={topic.title}>
                  <table><thead><tr>{topic.table.columns.map((column) => <th scope="col" key={column}>{column}</th>)}</tr></thead>
                    <tbody>{topic.table.rows.map(([label, ...cells]) => <tr key={label}>
                      <th scope="row">{label}</th>{cells.map((cell, index) => <td key={index}>{cell}</td>)}
                    </tr>)}</tbody>
                  </table>
                </div>}
                {topic.example && <div className="interview-example">
                  <CodeExampleBlock code={topic.example.code} language={topic.example.language} label={topic.title} />
                  <p>Expected output <code>{topic.example.expected}</code></p>
                </div>}
              </div>
            </details>}
            <div className="interview-topic-links">
              {topic.related && <Link className="text-link" to={topic.related.href}>Study {topic.related.title}</Link>}
              {topic.practice && <button className="button secondary" type="button" onClick={startPractice}>Open practice</button>}
              <a className="text-link" href={topic.source.url} target="_blank" rel="noreferrer"
                title={topic.source.locator}>{topic.source.title} <span>({topic.source.version})</span></a>
            </div>
          </li>)}</ul>
      </section>;
    })}
  </section>;
}

type IndexedTopic = InterviewTopicHeading & { href: string };

export function InterviewTopicIndex({ topics, emphasis }: { topics: IndexedTopic[]; emphasis?: InterviewLevel }) {
  useInterviewAnchor();
  if (!topics.length) return null;

  const available = levels.filter((level) => topics.some((topic) => topic.level === level));
  const ordered = emphasis ? [...available.filter((level) => levels.indexOf(level) <= levels.indexOf(emphasis)).reverse(),
    ...available.filter((level) => levels.indexOf(level) > levels.indexOf(emphasis))] : available;
  return <section className="lesson-sequence interview-index" id="interview-checklist">
    <h2>Interview checklist</h2>
    <nav aria-label="Interview topics by level">
      {ordered.map((level) => <a key={level} className="text-link" href={"#interview-checklist-" + level}>{interviewLevels[level]}</a>)}
    </nav>
    {ordered.map((level) => <section key={level} id={"interview-checklist-" + level} className="interview-level">
      <h3>{interviewLevels[level]}</h3>
      <ul>{topics.filter((topic) => topic.level === level).map((topic) =>
        <li key={topic.id}><Link className="text-link" to={topic.href}>{topic.title}</Link></li>)}</ul>
    </section>)}
  </section>;
}
