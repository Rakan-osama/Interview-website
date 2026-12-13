import type { Assessment } from "./assessment";

export type EvidenceGroup = string[] | { aliases: string[] };
export type RubricCriterion = {
  id: string;
  label: string;
  description: string;
  claimIds: string[];
  evidenceGroups: EvidenceGroup[];
  weight: number;
  position: number;
  terms?: string[];
};

export type LessonSummary = {
  questionVersion?: number | null;
  practiceByDifficulty?: Record<string, number>;
  id: string;
  slug: string;
  legacyKey: string | null;
  title: string;
  objective: string;
  sortOrder: number;
  completed: boolean;
  isTrackExam?: boolean;
  group?: string | null;
  examQuestionCount?: number | null;
  interviewTopics?: InterviewTopicHeading[];
};

export type InterviewLevel = "junior" | "mid-level" | "senior";
export type InterviewTopicHeading = { id: string; title: string; level: InterviewLevel };
export type InterviewTopicLink = { id: string; title: string; href: string };
export type InterviewTopic = InterviewTopicHeading & {
  summary: string;
  sourceKey: string;
  source: { title: string; url: string; version: string; locator: string };
  details?: string[];
  related?: InterviewTopicLink;
  table?: { columns: string[]; rows: string[][] };
  example?: { language: string; code: string; expected: string };
  practice?: boolean;
};

export type Track = {
  id: string;
  slug: string;
  title: string;
  titleAr?: string | null;
  description: string;
  category: string;
  section?: { slug: string; title: string; position: number } | null;
  projectCase?: { title: string; source: string; constraint: string; failure: string; code: string; verification: string; language?: string; expected?: string; projectSlug?: string } | null;
  lessons: LessonSummary[];
};

export type CodeExample = { language: string; label: string; code: string; walkthrough: string; expectedResult?: string };
export type GuidedQuestion = { question: string; answer: string };
export type TeachingExample = { title: string; language: string; code: string; expected: string; walkthrough: string; runnable?: boolean };
export type GuidedLesson = {
  intro: string; goal: string; steps: string[]; expected: string; hint: string;
  starter: string; solution: string; checks: string;
  sources: Array<{ title: string; url: string }>;
  teaching?: {
    presentation?: "code" | "scenario" | "focused" | "deep";
    focusedPractice?: boolean;
    interview?: { answer: string; followUps: Array<{ question: string; guidance: string }> };
    opening?: TeachingExample;
    misconceptions?: Array<{ question: string; mistake: string; why: string; correction: string }>;
    references?: Array<{ title: string; url: string }>;
    sections: Array<{ title: string; text: string }>;
    examples: TeachingExample[];
  };
  exercise?: { kind: "fixture"; fileName: string; requirements: string; runCommand: string }
    | { kind: "artifact"; label: string; verification: string[] };
};
export type PracticeOption = { key: string; text: string };
export type PracticeFeedback = {
  score: number | null;
  state?: "pending" | "graded" | "ungraded" | "browser" | "local";
  criteria?: Array<{ label: string; description: string; score?: number; evidence?: string; feedback?: string }>;
  strengths: string[];
  gaps: string[];
  answer: { direct: string; reasoning: string; detailed: string; commonMistake: string; code?: string; followUp?: string; guidance?: string };
  options: Array<{ key: string; correct: boolean; rationale: string }>;
};
export type PracticeQuestion = {
  id: string; slug: string; type: "short_answer" | "single_choice" | "multiple_choice" | "artifact_analysis" | "feature_design" | "production_incident";
  difficulty: "foundation" | "applied" | "production" | "staff";
  title: string; prompt: string; context: string | null;
  learningSectionKey: string | null;
  hint?: string | null;
  artifact: { kind: string; language: string; content: string; checks?: string; expected?: string; requirements?: string; localRun?: { fileName: string; requirements: string; command: string } } | null;
  required: boolean; weight: number; position: number; options: PracticeOption[];
  response: { value: { text?: string; code?: string; selected?: string[] }; score: number | null; submitted: boolean; feedback: PracticeFeedback | null } | null;
};
export type PracticeAttempt = { id: string; status: "in_progress" | "passed" | "needs_work"; score: number | null; submitted: number; total: number; passed: boolean; answersUnlocked: boolean; questionSetVersion: number; feedbackMode: "immediate" | "sealed"; gradingPending?: boolean; gradeScope?: "full" | "objective" | "partial"; scoredWeight?: number; possibleWeight?: number; plannerOutcome?: "pending" | "passed" | "needs_work" | "ungraded" | null };
export type PracticeQuestionSet = {
  lessonId: string; version: number; latestVersion: number; feedbackMode: "immediate" | "sealed"; latestFeedbackMode: "immediate" | "sealed";
  attempt: PracticeAttempt | null; questions: PracticeQuestion[];
  otherInProgress: Array<{ id: string; version: number }>;
  recentResults: Array<{ id: string; version: number; completedAt: string }>;
};
export type MechanismStep = { title: string; description: string };
export type FailureMode = { cause: string; symptom: string; prevention: string; recovery: string; monitoring: string };
export type ConceptContent = {
  schemaVersion: number;
  summary: string;
  definition: string;
  guidedQuestions?: GuidedQuestion[];
  mechanismSteps?: MechanismStep[];
  mechanism?: string;
  whenToUse: string[];
  whenNotToUse: string[];
  productionScenarios?: Array<{ context: string; decision: string; constraints: string }>;
  failureModes?: FailureMode[];
  useCases?: string[];
  tradeOffs?: string[];
  codeExamples: CodeExample[];
  glossary?: Array<{ term: string; definition: string }>;
  verificationChecklist?: string[];
  reviewStatus?: "draft" | "automated_verified" | "editorial_reviewed" | "needs_update";
  reviewedAt?: string | null;
};
export type LessonLearningContent = {
  schemaVersion: number;
  contentRevision: number;
  contentHash?: string;
  depth: "full" | "brief";
  readingMinutes: number;
  topicKeywords: string[];
  brief: string;
  definition: string;
  overview: { summary: string; whyItMatters: string; learningOutcome: string };
  focusPoints: Array<{ id: string; title: string; explanation: string; relatedQuestionSlugs: string[] }>;
  sections: Array<{
    id: string;
    kind: "explanation" | "mechanism" | "example" | "warning" | "production";
    level: "core" | "applied" | "production" | "staff";
    title: string;
    paragraphs: string[];
    bullets: string[];
    relatedQuestionSlugs: string[];
  }>;
  workedExample: { title: string; scenario: string; input: string; decision: string; outcome: string; explanation: string };
  artifacts: Array<{
    kind: string; language: string; label: string; purpose: string; assumptions: string[]; content: string;
    walkthrough: string[]; expectedResult: string; relatedQuestionSlugs: string[];
  }>;
  commonMistakes: Array<{ mistake: string; consequence: string; correction: string }>;
  production: { constraints: string[]; failure: string; monitoring: string[]; verification: string[] };
  quickChecks: Array<{ id: string; afterSection: string; question: string; answer: string; relatedQuestionSlugs: string[] }>;
  deepDives: Array<{ id: string; title: string; paragraphs: string[]; tradeOffs: string[]; relatedQuestionSlugs: string[] }>;
  glossary: Array<{ term: string; definition: string }>;
  guidedQuestions: GuidedQuestion[];
  mechanismSteps: MechanismStep[];
  productionScenarios: Array<{ context: string; decision: string; constraints: string }>;
  failureModes: FailureMode[];
  whenToUse: string[];
  whenNotToUse: string[];
  verificationChecklist: string[];
  codeExamples: CodeExample[];
  sources: LearningSource[];
  interviewTopics?: InterviewTopic[];
  interviewExamTopics?: InterviewTopicLink[];
  reviewStatus?: "draft" | "automated_verified" | "editorial_reviewed" | "needs_update";
  reviewedAt?: string | null;
};
export type LessonVisual = {
  id: string;
  kind: "pipeline" | "data-flow" | "sequence" | "state-machine" | "architecture" | "comparison" | "entity-relationship" | "transaction-timeline" | "flow" | "state";
  schemaVersion?: number;
  layout?: string;
  title: string;
  caption: string;
  altText: string;
  data: {
    width?: number;
    height?: number;
    nodes: Array<{ id: string; label: string; group?: string; x?: number; y?: number }>;
    edges: Array<{ from: string; to: string; label?: string }>;
    annotations?: Array<{ label: string; text: string }>;
  };
};
export type LearningSource = {
  id?: string;
  title: string;
  url: string;
  publisher: string;
  applicableVersion?: string | null;
  sectionLocator?: string | null;
  reviewedAt?: string | null;
  isPrimary?: boolean;
};

export type CompetencyLesson = LessonSummary & { track: { slug: string; title: string } };
export type CompetencyModule = {
  id: string; key: string; title: string; summary: string; position: number;
  progress: { completed: number; total: number };
  lessons?: CompetencyLesson[];
};
export type Competency = {
  id: string; slug: string; title: string; summary: string; outcomes: string[]; position: number;
  progress: { completed: number; total: number; percentage: number };
  modules: CompetencyModule[];
};

export type Lesson = LessonSummary & {
  metadata?: { level: "foundation" | "applied" | "production"; outcomes: string[]; prerequisites: Array<{ id: string; title: string; slug: string; trackSlug: string }> } | null;
  explanation: string;
  plainExplanation: string;
  interviewQuestion: string;
  modelAnswer: string;
  pitfall: string;
  code: string | null;
  solution: string | null;
  practicalExample: string;
  commonMistake: string;
  referenceSolution: string;
  concepts: Array<{ id?: string; slug: string; title: string; group: string; intro: string; content?: ConceptContent }>;
  learningConcept: { id?: string; slug: string; title: string; group: string; intro: string; content: ConceptContent } | null;
  learningContent: LessonLearningContent;
  guidedLesson?: GuidedLesson | null;
  contentDepth: "full" | "brief";
  canonicalPath: string;
  retiredFrom: { id: string; title: string; reason: string; historyPath?: string | null; studyTopic?: InterviewTopicLink | null } | null;
  archive?: { trackSlug: string; hasPractice: boolean; studyTopic?: InterviewTopicLink | null } | null;
  sources: LearningSource[];
  rubric: RubricCriterion[];
  interview: { scenario: string; question: string; answerStructure: string[]; modelAnswer: string };
  codeExamples: CodeExample[];
  visuals: LessonVisual[];
  questionBrief: {
    context: string;
    task: string;
    requirements: Array<{ id: string; title: string; explanation: string; evidenceGroups: EvidenceGroup[]; claimIds: string[]; weight: number }>;
    answerStructure: string[];
    successDefinition: string;
  };
  learnerState: { answer: string; draftVersion: number | null; completed: boolean; assessment: Assessment | null };
  track: Pick<Track, "id" | "slug" | "title" | "titleAr">;
};
