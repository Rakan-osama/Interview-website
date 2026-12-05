import { QueryClient, QueryClientProvider } from "@tanstack/react-query";
import { renderToStaticMarkup } from "react-dom/server";
import { MemoryRouter } from "react-router-dom";
import { describe, expect, it } from "vitest";
import type { Lesson, PracticeQuestion, PracticeQuestionSet } from "../../entities/curriculum";
import { PracticeStage } from "./PracticeStage";

const lesson = { id: "lesson", slug: "named-arguments", track: { slug: "php-fundamentals" } } as Lesson;
const question: PracticeQuestion = {
  id: "question", slug: "named-call", type: "single_choice", difficulty: "applied", title: "Named call",
  prompt: "What happens to the existing named call?", context: null, learningSectionKey: null,
  artifact: null, required: true, weight: 15, position: 0,
  options: [{ key: "option2", text: "It succeeds" }, { key: "option1", text: "Unknown named parameter" }],
  response: {
    submitted: true, value: { selected: ["option2"] }, score: 0,
    feedback: {
      score: 0, strengths: [], gaps: [],
      answer: { direct: "The call fails.", reasoning: "PHP binds before entering the body.", detailed: "The declared parameter name has changed.", commonMistake: "A positional call can still work." },
      options: [
        { key: "option1", correct: true, rationale: "The public name is gone." },
        { key: "option2", correct: false, rationale: "The named call cannot bind to this signature." },
      ],
    },
  },
};

const attempt: NonNullable<PracticeQuestionSet["attempt"]> = {
  id: "attempt", status: "in_progress", score: null, submitted: 1, total: 1, passed: false,
  answersUnlocked: false, questionSetVersion: 5, feedbackMode: "immediate",
};

function render(activeAttempt: PracticeQuestionSet["attempt"], questions: PracticeQuestion[]) {
  const client = new QueryClient();
  client.setQueryData<PracticeQuestionSet>(["practice", lesson.id, undefined], {
    lessonId: lesson.id, version: 5, latestVersion: 5, feedbackMode: activeAttempt?.feedbackMode ?? "immediate",
    latestFeedbackMode: "immediate", attempt: activeAttempt, questions, otherInProgress: [], recentResults: [],
  });
  return renderToStaticMarkup(<QueryClientProvider client={client}><MemoryRouter>
    <PracticeStage lesson={lesson} reviewSection={() => undefined} />
  </MemoryRouter></QueryClientProvider>);
}

describe("practice feedback", () => {
  it("opens the PHP workspace for a regression-test question", () => {
    const regression: PracticeQuestion = {
      ...question, type: "short_answer", title: "Write the regression tests", options: [], response: null,
      artifact: { kind: "php-practice", language: "php", content: "<?php\n$cases = [];", checks: "checkCase('Accept résumé', true);", requirements: "Enable mbstring for the local fallback." },
    };
    const html = render(attempt, [regression]);
    expect(html).toContain('aria-label="PHP 8.3 editor"');
    expect(html).toContain("Run checks");
    expect(html).toContain("Submit code");
    expect(html).not.toContain("Your written answer");
    const local = render(attempt, [{ ...regression, artifact: { ...regression.artifact!, localRun: {
      fileName: "local-fixture.php", command: "php local-fixture.php", requirements: "PHP with PDO SQLite.",
    } } }]);
    expect(local).toContain("php local-fixture.php");
    expect(local).toContain("Download script");
    expect(local).not.toContain("Run checks");
  });
  it("shows the correct option and explanation in displayed option order immediately", () => {
    const html = render(attempt, [question]);
    expect(html).toContain("<h3>Incorrect</h3>");
    expect(html).toContain("0 / 100");
    expect(html).toContain("B · Correct");
    expect(html).toContain("PHP binds before entering the body.");
    expect(html).toContain('It succeeds<small class="question-option-verdict incorrect">Your choice is incorrect</small>');
    expect(html).not.toContain("Your choice is correct");
  });

  it("marks each submitted choice independently in a multiple-select question", () => {
    const multipleChoice: PracticeQuestion = {
      ...question, type: "multiple_choice",
      response: { ...question.response!, value: { selected: ["option2", "option1"] } },
    };
    const html = render(attempt, [multipleChoice]);
    expect(html).toContain('It succeeds<small class="question-option-verdict incorrect">Your choice is incorrect</small>');
    expect(html).toContain('Unknown named parameter<small class="question-option-verdict correct">Your choice is correct</small>');
  });

  it("keeps feedback sealed until a formal set is completed", () => {
    const sealedQuestion = { ...question, response: { ...question.response!, score: null, feedback: null } };
    const html = render({ ...attempt, feedbackMode: "sealed" }, [sealedQuestion]);
    expect(html).toContain("Feedback opens after you complete this set.");
    expect(html).not.toContain("The public name is gone.");
    expect(html).not.toContain("question-option-verdict");
  });

  it("shows a completed set's submitted answer, worked answer, and objective grade", () => {
    const html = render({ ...attempt, status: "passed", score: 0, answersUnlocked: true, gradeScope: "objective", scoredWeight: 60, possibleWeight: 100 }, [question]);
    expect(html).toContain("Objective grade 0 / 100");
    expect(html).toContain("60 of 100 available points were graded.");
    expect(html).toContain('<h3>Your answer</h3><p>It succeeds<small class="question-option-verdict incorrect">Your choice is incorrect</small></p>');
    expect(html).toContain("The declared parameter name has changed.");
  });
});
