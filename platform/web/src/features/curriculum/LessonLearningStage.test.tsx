import { renderToStaticMarkup } from "react-dom/server";
import { MemoryRouter } from "react-router-dom";
import { describe, expect, it } from "vitest";
import type { GuidedLesson, Lesson, LessonLearningContent } from "../../entities/curriculum";
import { LessonLearningStage } from "./LessonLearningStage";
import { buildLessonDocumentOutline } from "./lessonDocumentOutline";
import { InterviewChecklist } from "./InterviewChecklist";

const summary = "A unique overview summary that must be rendered exactly once.";
const content = {
  schemaVersion: 2, contentRevision: 4, depth: "full", readingMinutes: 8, topicKeywords: ["money"], brief: "Brief", definition: "Definition",
  overview: { summary, whyItMatters: "It protects a production invariant.", learningOutcome: "Apply and verify the invariant." },
  focusPoints: [{ id: "guarantee", title: "Guarantee", explanation: "Understand the guarantee.", relatedQuestionSlugs: [] }],
  sections: [{ id: "core-idea", kind: "explanation", level: "core", title: "Core idea", paragraphs: ["Core explanation."], bullets: [], relatedQuestionSlugs: [] }],
  workedExample: { title: "Example", scenario: "Scenario", input: "Input", decision: "Decision", outcome: "Outcome", explanation: "Explanation" },
  artifacts: [{ kind: "trace", language: "text", label: "Trace", purpose: "Show behavior", assumptions: [], content: "input -> output", walkthrough: ["Trace it"], expectedResult: "Output", relatedQuestionSlugs: [] }],
  commonMistakes: [], production: { constraints: [], failure: "Failure", monitoring: [], verification: [] },
  quickChecks: [{ id: "check-one", afterSection: "core-idea", question: "What is guaranteed?", answer: "The invariant.", relatedQuestionSlugs: [] }],
  deepDives: [{ id: "trade-offs", title: "Trade-offs", paragraphs: ["Compare alternatives."], tradeOffs: ["Complexity"], relatedQuestionSlugs: [] }],
  glossary: [{ term: "Invariant", definition: "A condition that remains true." }], guidedQuestions: [], mechanismSteps: [], productionScenarios: [], failureModes: [], whenToUse: [], whenNotToUse: [], verificationChecklist: [], codeExamples: [], sources: [],
} satisfies LessonLearningContent;

const lesson = {
  title: "Money and numeric precision", learningContent: content, visuals: [], concepts: [],
  questionBrief: { requirements: [] },
} as unknown as Lesson;

it("renders the same interview point and citation in both lesson layouts", () => {
  const item = {
    id: "interview-example-contract", title: "Behavioral contract", level: "junior" as const, summary: "Explain the failure outcome.",
    sourceKey: "test-source", source: { url: "https://example.com/contract", title: "Contract reference", version: "PHP 8.4", locator: "Failure behavior" },
  };
  for (const guidedLesson of [undefined, guided]) {
    const interviewTopics = [item, ...Array.from({ length: 7 }, (_, i) => ({ ...item, id: "interview-follow-up-" + i, title: "Follow-up " + i }))];
    const markup = renderToStaticMarkup(<MemoryRouter>
      <LessonLearningStage startAnswer={() => undefined} lesson={{ ...lesson, guidedLesson, learningContent: { ...content, interviewTopics } }} />
    </MemoryRouter>);
    expect(markup).toContain('aria-label="Jump to an interview topic"');
    expect(markup).toContain('href="#interview-example-contract"');
    expect(markup).toContain('id="interview-example-contract"');
    expect(markup).toContain("Behavioral contract");
    expect(markup).toContain("PHP 8.4");
    expect(markup).toContain('href="https://example.com/contract"');
  }
});

it("shows exam study links without exposing explanation or answers", () => {
  const markup = renderToStaticMarkup(<MemoryRouter>
    <InterviewChecklist startPractice={() => undefined} examTopics={[{
      id: "interview-example-contract", title: "Contracts", href: "/tracks/oop/lessons/abstraction#interview-example-contract",
    }]} />
  </MemoryRouter>);
  expect(markup).toContain("Topics to review before the exam");
  expect(markup).toContain('href="/tracks/oop/lessons/abstraction#interview-example-contract"');
  expect(markup).not.toContain("Explanation and examples");
});

const guided: GuidedLesson = {
  intro: "A bounded queue absorbs bursts.",
  goal: "Keep accepted work moving.",
  starter: "ARRIVAL=900",
  solution: "ADMISSION=450",
  steps: ["Compare admission and completion."],
  expected: "The queue drains.",
  hint: "Examine the rate difference.",
  checks: "",
  sources: [],
};

describe("LessonLearningStage", () => {
  it("shows guided prerequisites and vocabulary without blocking the exercise", () => {
    const withMetadata: Lesson = { ...lesson, guidedLesson: { ...guided, exercise: { kind: "artifact", label: "Trace", verification: ["Compare rates"] } },
      metadata: { level: "foundation", outcomes: ["Explain queue capacity"], prerequisites: [{ id: "intro", title: "HTTP basics", trackSlug: "http", slug: "basics" }] } };
    const html = renderToStaticMarkup(<MemoryRouter><LessonLearningStage lesson={withMetadata} startAnswer={() => undefined} /></MemoryRouter>);
    expect(html).toContain('href="/tracks/http/lessons/basics"');
    expect(html).toContain("Explain queue capacity");
    expect(html).toContain("Key terms");
    expect(html).toContain("A condition that remains true.");
    expect(html).toContain("Open practice");
  });
  it("renders the summary once and keeps the outline synchronized with rendered sections", () => {
    const html = renderToStaticMarkup(<LessonLearningStage lesson={lesson} startAnswer={() => undefined} />);
    expect(html.split(summary).length - 1).toBe(1);

    const outline = buildLessonDocumentOutline(content, { hasVisuals: false, hasConcepts: false });
    for (const { id } of outline) {
      expect(html.split(`id="${id}"`).length - 1).toBe(1);
      expect(html).toContain(`href="#${id}"`);
    }
  });

  it("renders local prerequisites, the exact command, and the fixture downloads", () => {
    const fixture: GuidedLesson = {
      ...guided,
      exercise: { kind: "fixture", fileName: "exercise.php", requirements: "PHP with PDO SQLite.", runCommand: "php exercise.php" },
    };
    const html = renderToStaticMarkup(<LessonLearningStage lesson={{ ...lesson, guidedLesson: fixture }} startAnswer={() => undefined} />);
    expect(html).toContain("PHP with PDO SQLite.");
    expect(html).toContain("php exercise.php");
    expect(html).toContain("Download starter with checks");
    expect(html).not.toContain("PHP 8.3 editor");
  });

  it("renders artifact evidence and verification without script controls", () => {
    const artifact: GuidedLesson = {
      ...guided,
      exercise: { kind: "artifact", label: "Overload snapshot", verification: ["Check the age of the oldest job."] },
    };
    const html = renderToStaticMarkup(<LessonLearningStage lesson={{ ...lesson, guidedLesson: artifact }} startAnswer={() => undefined} />);
    expect(html).toContain("ARRIVAL=900");
    expect(html).toContain("Overload snapshot");
    expect(html).toContain("Check the age of the oldest job.");
    expect(html).not.toContain("Download starter");
  });
});
