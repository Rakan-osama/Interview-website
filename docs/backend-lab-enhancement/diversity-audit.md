# Curriculum quality baseline · 13 December 2026

Before changes, the effective Laravel catalog included 498 entries. The local XAMPP database held 15,362 historical and current questions, 14 practice attempts and 67 learner responses. Twelve attempts referenced superseded sets. PracticeController selected the last attempt by default, obscuring newer versions.

The following counts use the latest guided definitions after all overrides and the LessonContentCompiler output.

| Metric | Baseline |
| --- | ---: |
| Current questions including exams | 2,994 |
| Entries with exactly six questions | 497 |
| Entries starting with four choices then analysis and short answer | 475 |
| Single choice / analysis / short answer | 1,904 / 520 / 570 |
| Applied / production / junior / mid-level / senior / advanced | 2,742 / 12 / 22 / 66 / 130 / 22 |
| Duplicate prompts after lowercasing and whitespace normalization | 0 |
| Repeated direct answers beyond first occurrence | 16 |
| Follow-up occurrences / unique text | 604 / 559 |
| Compiled entries containing the legacy phrase “without proving” | 399 |

The two general follow-ups about testing a conclusion and naming a limiting assumption each appeared 22 times. Vocabulary coverage, four self-ratings and random ordering cannot establish demonstrated competence. The bank has no independent human review evidence for generated variants.

A first token-set screen at Jaccard similarity 0.70 across 2,849 prompts containing at least six unique tokens flagged three pairs. In 0-7 questions 1 and 2 test value vs reference capture. In 50-0 questions 1 and 2 test different delivery windows. Both pairs need contextual review. The guard vs caretaker match in 13-0 and Memento is a wording collision across unrelated subjects. A text similarity score cannot establish semantic equivalence. Retain justified contrasts and review scenario, required claims and expected reasoning together.

Primary sources of repetition include fixed indices in GuidedLesson and FoundationLessons, the six-item audit assumption, position-based seeding defaults and auxiliary learning_content left over from legacy lesson exports. The release must retain immutable historical questions, avoid exposing active keys during sealed sessions and preserve all saved learner data.
