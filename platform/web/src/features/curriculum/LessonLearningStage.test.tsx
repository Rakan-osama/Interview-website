import { renderToStaticMarkup } from "react-dom/server";
import { describe, expect, it } from "vitest";
import type { Lesson, LessonLearningContent } from "../../entities/curriculum";
import { LessonLearningStage } from "./LessonLearningStage";
import { buildLessonDocumentOutline } from "./lessonDocumentOutline";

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

describe("LessonLearningStage", () => {
  it("renders the summary once and keeps the outline synchronized with rendered sections", () => {
    const html = renderToStaticMarkup(<LessonLearningStage lesson={lesson} startAnswer={() => undefined} />);
    expect(html.split(summary).length - 1).toBe(1);

    const outline = buildLessonDocumentOutline(content, { hasVisuals: false, hasConcepts: false });
    for (const { id } of outline) {
      expect(html.split(`id="${id}"`).length - 1).toBe(1);
      expect(html).toContain(`href="#${id}"`);
    }
  });
});
