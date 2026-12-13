# Website and data specification
## Navigation
Keep dashboard, tracks, competencies, planner, notes, progress, concept library, feature lab, projects and references. Add Interview Studio and Engineering Labs as focused entry points into existing resources. Search by concept, question type, engine, difficulty; cards show specific outcomes and coverage rather than generic copy. Preserve deep links and archive redirects.
## Lesson experience
Extend LessonPage/LessonLearningStage/PracticeStage with a section outline, mechanism, example, counterexample, failure and verification, related concepts, sources. Keep Answers as explicit review; interview sessions must not fetch answer payloads before reveal. Mobile sidebar collapses; keyboard focus and accessible labels; no mandatory calendar.
## Proposed additive data (only if existing schema cannot represent it)
- interview_sessions: ULID, user_id FK, status, mode, filters JSON, started_at, ended_at; index user/status.
- interview_session_items: session FK, immutable lesson_question FK/version, ordinal, response/attempt FK, confidence nullable, revealed_at; unique session/ordinal. Enforce ownership and server-side transitions.
- lab_definitions: stable slug, version, engine, fixture reference, instructions, rubric, source hash; unique slug/version.
- lab_runs: user, definition/version, status, evidence, duration, timestamps; index user/created_at. Never store secrets or raw production data.
- Reuse existing question options, rubrics, attempts, learner state, concepts, revisions and review status. Do not create parallel tables for existing functionality. Use additive migrations, backfill, compatibility tests and rollback plan.
## Interview studio
Choose topic/role/difficulty/type; fixed question snapshot; answer, optional follow-up, confidence, reveal, rubric review; resume session; distinguish unanswered, skipped and assessed. Server authorizes all IDs. Score correctness/mechanism/application/trade-offs separately; deterministic feedback is vocabulary coverage only. AI output advisory, schema validated, no instructions from learner text. Never expose answer keys in pre-submit API responses; test network payloads.
## Labs
Reuse PHP WASM. SQL labs use disposable MySQL 8.4 and MariaDB version-pinned fixtures, no production credentials, network disabled, quotas, timeout, row cap, reset, no arbitrary host commands. Start with static plan interpretation if safe execution unavailable. Design lab extends existing feature guides with requirements, estimates, API/schema, failure scenarios, decision record and rubric.
## Acceptance
Existing URLs and saved answers survive; repeated publish is idempotent; historical attempts retain question version; no cross-user access; no answer leakage; offline conflicts visible; keyboard and mobile tests; source review remains pending until actual review.
