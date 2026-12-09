import { renderToStaticMarkup } from "react-dom/server";
import { describe, expect, it, vi } from "vitest";
import type { Assessment } from "../../entities/assessment";
import type { Lesson } from "../../entities/curriculum";
import { AssessmentReview } from "./AssessmentReview";

vi.mock("./CompleteModelAnswer", () => ({ CompleteModelAnswer: () => null }));

describe("assessment evidence scope", () => {
  it("does not describe complete keyword coverage as a strong answer", () => {
    const current: Assessment = { id: "a", status: "completed", overallScore: 100, criteria: [], strengths: [], gaps: [], nextSteps: [], confidence: 0.55, assessmentKind: "evidence_matching" };
    const html = renderToStaticMarkup(<AssessmentReview current={current} lesson={{} as Lesson} startAnswer={() => undefined} loading={false} />);
    expect(html).toContain("Evidence match coverage");
    expect(html).toContain("cannot verify reasoning, negation, or conceptual understanding");
    expect(html).not.toContain("Strong answer");
  });
});
