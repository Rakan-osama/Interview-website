<?php

return array (
  'legacyKey' => '0-13',
  'slug' => 'json-failures-13',
  'title' => 'JSON failures',
  'position' => 13,
  'fields' => 
  array (
    'objective' => 'Explain the guarantee behind JSON failures, apply it to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\', identify its failure boundary, and verify the result with observable evidence.',
    'explanation' => 'Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types.

The core idea
Use JSON_BIGINT_AS_STRING when integer identifiers may exceed supported integer range, or require IDs as strings in the contract.

Treat JSON failures as a contract at the boundary raised by this question: A downstream API returns malformed JSON and big integer IDs. How would you decode safely? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.

How it works
Trace JSON failures from the scenario input through the decision point to the result for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. At each step, connect the mechanism to the specific evidence required by this topic.

Worked example
The team is implementing JSON failures and must resolve this concrete requirement: A downstream API returns malformed JSON and big integer IDs. How would you decode safely? Acceptance evidence covers throw on error, shape validation, big integers, valid null, so the review can distinguish the intended result from a superficially successful implementation.

A defensible JSON failures decision answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.

Common mistake and correction
The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected.

Correct the JSON failures design for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.

Using it in production
Production use of JSON failures for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
    'plain_explanation' => 'Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types.',
    'practical_example' => 'The team is implementing JSON failures and must resolve this concrete requirement: A downstream API returns malformed JSON and big integer IDs. How would you decode safely? Acceptance evidence covers throw on error, shape validation, big integers, valid null, so the review can distinguish the intended result from a superficially successful implementation.',
    'interview_question' => 'A downstream API returns malformed JSON and big integer IDs. How would you decode safely? Answer requirements: address throw on error; shape validation; big integers; valid null. Finish with one concrete decision, one important failure mode or trade-off, and one way to verify the result.',
    'model_answer' => 'Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types. Use JSON_BIGINT_AS_STRING when integer identifiers may exceed supported integer range, or require IDs as strings in the contract. Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types. The main failure to prevent is: The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected. Verify throw on error with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
    'code' => NULL,
    'reference_solution' => 'Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types. Use JSON_BIGINT_AS_STRING when integer identifiers may exceed supported integer range, or require IDs as strings in the contract. Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types. The main failure to prevent is: The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected. Verify throw on error with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
    'common_mistake' => 'The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected.',
    'pitfall' => 'The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected.',
  ),
  'content' => 
  array (
    'schemaVersion' => 2,
    'contentRevision' => 4,
    'depth' => 'full',
    'readingMinutes' => 10,
    'topicKeywords' => 
    array (
      0 => 'json',
      1 => 'failures',
      2 => 'json_throw_on_error',
      3 => 'jsonexception',
      4 => 'validate',
      5 => 'shape',
      6 => 'json_bigint_as_string',
      7 => 'string',
      8 => 'null',
    ),
    'brief' => 'Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types.',
    'definition' => 'Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types. Use JSON_BIGINT_AS_STRING when integer identifiers may exceed supported integer range, or require IDs as strings in the contract.',
    'overview' => 
    array (
      'summary' => 'Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types.',
      'whyItMatters' => 'This decision matters because an incorrect answer to \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' can violate the JSON failures guarantee while the surrounding operation still appears successful.',
      'learningOutcome' => 'Explain the guarantee behind JSON failures, apply it to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\', identify its failure boundary, and verify the result with observable evidence.',
    ),
    'focusPoints' => 
    array (
      0 => 
      array (
        'id' => 'focus-guarantee',
        'title' => 'Guarantee and boundary',
        'explanation' => 'State what JSON failures guarantees for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\', identify the component that owns the decision, and name the condition that keeps the guarantee valid in this scenario.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'focus-1',
        'title' => 'throw on error',
        'explanation' => 'For JSON failures, explain throw on error with concrete evidence such as json_throw_on_error, jsonexception and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'focus-2',
        'title' => 'shape validation',
        'explanation' => 'For JSON failures, explain shape validation with concrete evidence such as validate, shape and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      3 => 
      array (
        'id' => 'focus-3',
        'title' => 'big integers',
        'explanation' => 'For JSON failures, explain big integers with concrete evidence such as json_bigint_as_string, string and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      4 => 
      array (
        'id' => 'focus-4',
        'title' => 'valid null',
        'explanation' => 'For JSON failures, explain valid null with concrete evidence such as null and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. Explain why the evidence changes the decision instead of listing terminology.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
        ),
      ),
      5 => 
      array (
        'id' => 'focus-failure',
        'title' => 'Failure boundary',
        'explanation' => 'For \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\', locate the first state or assumption that can violate the JSON failures guarantee, then define the evidence that proves recovery rather than merely hiding the symptom.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'respond-to-the-production-incident',
        ),
      ),
    ),
    'sections' => 
    array (
      0 => 
      array (
        'id' => 'core-idea',
        'kind' => 'explanation',
        'level' => 'core',
        'title' => 'The core idea',
        'paragraphs' => 
        array (
          0 => 'Use JSON_BIGINT_AS_STRING when integer identifiers may exceed supported integer range, or require IDs as strings in the contract.',
          1 => 'Treat JSON failures as a contract at the boundary raised by this question: A downstream API returns malformed JSON and big integer IDs. How would you decode safely? The contract is useful only when the owner, input, authoritative state, and observable outcome are explicit.',
        ),
        'bullets' => 
        array (
        ),
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
          1 => 'choose-the-sound-decision',
        ),
      ),
      1 => 
      array (
        'id' => 'how-it-works',
        'kind' => 'mechanism',
        'level' => 'core',
        'title' => 'How it works',
        'paragraphs' => 
        array (
          0 => 'Trace JSON failures from the scenario input through the decision point to the result for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. At each step, connect the mechanism to the specific evidence required by this topic.',
        ),
        'bullets' => 
        array (
          0 => 'throw on error: For JSON failures, explain throw on error with concrete evidence such as json_throw_on_error, jsonexception and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
          1 => 'shape validation: For JSON failures, explain shape validation with concrete evidence such as validate, shape and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
          2 => 'big integers: For JSON failures, explain big integers with concrete evidence such as json_bigint_as_string, string and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
          3 => 'valid null: For JSON failures, explain valid null with concrete evidence such as null and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
        ),
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
          1 => 'analyze-the-artifact',
        ),
      ),
      2 => 
      array (
        'id' => 'worked-example',
        'kind' => 'example',
        'level' => 'applied',
        'title' => 'Worked example',
        'paragraphs' => 
        array (
          0 => 'The team is implementing JSON failures and must resolve this concrete requirement: A downstream API returns malformed JSON and big integer IDs. How would you decode safely? Acceptance evidence covers throw on error, shape validation, big integers, valid null, so the review can distinguish the intended result from a superficially successful implementation.',
          1 => 'A defensible JSON failures decision answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\', identifies the authoritative result, and records a check that would fail if the guarantee were broken.',
        ),
        'bullets' => 
        array (
          0 => 'Input: isolate the value, request, event, or state involved in \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
          1 => 'Decision: apply the JSON failures rule at the component that owns the invariant.',
          2 => 'Output: verify a result that separates correct behavior from the named failure.',
        ),
        'relatedQuestionSlugs' => 
        array (
          0 => 'analyze-the-artifact',
          1 => 'design-the-feature-boundary',
        ),
      ),
      3 => 
      array (
        'id' => 'common-mistakes',
        'kind' => 'warning',
        'level' => 'applied',
        'title' => 'Common mistake and correction',
        'paragraphs' => 
        array (
          0 => 'The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected.',
          1 => 'Correct the JSON failures design for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' by restating the violated requirement, moving enforcement to the authoritative boundary, and adding a regression check for the exact failing condition.',
        ),
        'bullets' => 
        array (
        ),
        'relatedQuestionSlugs' => 
        array (
          0 => 'analyze-the-artifact',
        ),
      ),
      4 => 
      array (
        'id' => 'production-use',
        'kind' => 'production',
        'level' => 'production',
        'title' => 'Using it in production',
        'paragraphs' => 
        array (
          0 => 'Production use of JSON failures for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' must remain correct when the scenario is retried, receives invalid input, or reaches the failure condition. Operational evidence must measure the promised outcome, not only the absence of exceptions.',
        ),
        'bullets' => 
        array (
          0 => 'Verify throw on error with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
          1 => 'Verify shape validation with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
          2 => 'Verify big integers with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
          3 => 'Verify valid null with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
        ),
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
          1 => 'respond-to-the-production-incident',
        ),
      ),
    ),
    'mechanismSteps' => 
    array (
      0 => 
      array (
        'title' => 'throw on error',
        'description' => 'For JSON failures, explain throw on error with concrete evidence such as json_throw_on_error, jsonexception and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
      ),
      1 => 
      array (
        'title' => 'shape validation',
        'description' => 'For JSON failures, explain shape validation with concrete evidence such as validate, shape and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
      ),
      2 => 
      array (
        'title' => 'big integers',
        'description' => 'For JSON failures, explain big integers with concrete evidence such as json_bigint_as_string, string and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
      ),
      3 => 
      array (
        'title' => 'valid null',
        'description' => 'For JSON failures, explain valid null with concrete evidence such as null and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
      ),
    ),
    'workedExample' => 
    array (
      'title' => 'A concrete JSON failures decision',
      'scenario' => 'The team is implementing JSON failures and must resolve this concrete requirement: A downstream API returns malformed JSON and big integer IDs. How would you decode safely? Acceptance evidence covers throw on error, shape validation, big integers, valid null, so the review can distinguish the intended result from a superficially successful implementation.',
      'input' => 'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?',
      'decision' => 'Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types.',
      'outcome' => 'An observable result that satisfies the JSON failures guarantee.',
      'explanation' => 'Compare the result with the stated question and exercise the named failure before accepting the JSON failures design.',
    ),
    'artifacts' => 
    array (
      0 => 
      array (
        'kind' => 'decision-record',
        'language' => 'plain-text',
        'label' => 'JSON failures worked artifact',
        'purpose' => 'Inspect how the JSON failures decision represents its input, guarantee, failure, and evidence.',
        'assumptions' => 
        array (
          0 => 'The interview question defines the boundary that the JSON failures decision must protect.',
        ),
        'content' => 'Decision: JSON failures
Question: A downstream API returns malformed JSON and big integer IDs. How would you decode safely?
Required guarantee: Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types.
Failure to prevent: The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected.
Evidence: throw on error; shape validation; big integers; valid null',
        'walkthrough' => 
        array (
          0 => 'Locate the input and owner for JSON failures.',
          1 => 'Trace the decision to its authoritative result.',
          2 => 'Exercise the failure and verify the recovery evidence.',
        ),
        'expectedResult' => 'The artifact makes the JSON failures guarantee testable and exposes the named failure instead of hiding it.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'analyze-the-artifact',
        ),
      ),
    ),
    'commonMistakes' => 
    array (
      0 => 
      array (
        'mistake' => 'The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected.',
        'consequence' => 'The JSON failures result can look successful while its required guarantee is false.',
        'correction' => 'Enforce the rule at the authoritative boundary and verify the failing condition directly.',
      ),
    ),
    'production' => 
    array (
      'constraints' => 
      array (
        0 => 'The team is implementing JSON failures and must resolve this concrete requirement: A downstream API returns malformed JSON and big integer IDs. How would you decode safely? Acceptance evidence covers throw on error, shape validation, big integers, valid null, so the review can distinguish the intended result from a superficially successful implementation.',
      ),
      'failure' => 'The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected.',
      'monitoring' => 
      array (
        0 => 'Verify throw on error with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
        1 => 'Verify shape validation with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
        2 => 'Verify big integers with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
        3 => 'Verify valid null with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
      ),
      'verification' => 
      array (
        0 => 'Verify throw on error with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
        1 => 'Verify shape validation with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
        2 => 'Verify big integers with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
        3 => 'Verify valid null with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
      ),
    ),
    'quickChecks' => 
    array (
      0 => 
      array (
        'id' => 'check-guarantee',
        'afterSection' => 'core-idea',
        'question' => 'What exact guarantee does JSON failures provide when answering \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'?',
        'answer' => 'Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types. Use JSON_BIGINT_AS_STRING when integer identifiers may exceed supported integer range, or require IDs as strings in the contract.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'explain-the-core-guarantee',
        ),
      ),
      1 => 
      array (
        'id' => 'check-mechanism',
        'afterSection' => 'how-it-works',
        'question' => 'Which JSON failures decisions and evidence must be traced for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'?',
        'answer' => 'throw on error: For JSON failures, explain throw on error with concrete evidence such as json_throw_on_error, jsonexception and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. shape validation: For JSON failures, explain shape validation with concrete evidence such as validate, shape and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. big integers: For JSON failures, explain big integers with concrete evidence such as json_bigint_as_string, string and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. valid null: For JSON failures, explain valid null with concrete evidence such as null and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'select-production-evidence',
        ),
      ),
      2 => 
      array (
        'id' => 'check-example',
        'afterSection' => 'worked-example',
        'question' => 'How should the team use JSON failures to resolve \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'?',
        'answer' => 'The team is implementing JSON failures and must resolve this concrete requirement: A downstream API returns malformed JSON and big integer IDs. How would you decode safely? Acceptance evidence covers throw on error, shape validation, big integers, valid null, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'analyze-the-artifact',
          1 => 'design-the-feature-boundary',
        ),
      ),
      3 => 
      array (
        'id' => 'check-failure',
        'afterSection' => 'production-use',
        'question' => 'What can fail in JSON failures while answering \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\', and which evidence confirms recovery?',
        'answer' => 'The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
        'relatedQuestionSlugs' => 
        array (
          0 => 'respond-to-the-production-incident',
        ),
      ),
    ),
    'deepDives' => 
    array (
      0 => 
      array (
        'id' => 'staff-trade-offs',
        'title' => 'Staff-level trade-offs for JSON failures',
        'paragraphs' => 
        array (
          0 => 'At Staff level, compare the JSON failures guarantee with the simplest alternative that could answer \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. Make ownership, failure recovery, and operational cost explicit before accepting extra machinery.',
        ),
        'tradeOffs' => 
        array (
          0 => 'For JSON failures, trade off throw on error against implementation complexity and the cost of proving its evidence in production for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
          1 => 'For JSON failures, trade off shape validation against implementation complexity and the cost of proving its evidence in production for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
          2 => 'For JSON failures, trade off big integers against implementation complexity and the cost of proving its evidence in production for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
          3 => 'For JSON failures, trade off valid null against implementation complexity and the cost of proving its evidence in production for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
        ),
        'relatedQuestionSlugs' => 
        array (
          0 => 'design-the-feature-boundary',
          1 => 'respond-to-the-production-incident',
        ),
      ),
    ),
    'glossary' => 
    array (
      0 => 
      array (
        'term' => 'throw on error',
        'definition' => 'For JSON failures, explain throw on error with concrete evidence such as json_throw_on_error, jsonexception and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. Evidence vocabulary: json_throw_on_error, jsonexception.',
      ),
      1 => 
      array (
        'term' => 'shape validation',
        'definition' => 'For JSON failures, explain shape validation with concrete evidence such as validate, shape and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. Evidence vocabulary: validate, shape.',
      ),
      2 => 
      array (
        'term' => 'big integers',
        'definition' => 'For JSON failures, explain big integers with concrete evidence such as json_bigint_as_string, string and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. Evidence vocabulary: json_bigint_as_string, string.',
      ),
      3 => 
      array (
        'term' => 'valid null',
        'definition' => 'For JSON failures, explain valid null with concrete evidence such as null and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. Evidence vocabulary: null.',
      ),
    ),
    'guidedQuestions' => 
    array (
      0 => 
      array (
        'question' => 'What exact guarantee does JSON failures provide when answering \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'?',
        'answer' => 'Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types. Use JSON_BIGINT_AS_STRING when integer identifiers may exceed supported integer range, or require IDs as strings in the contract.',
      ),
      1 => 
      array (
        'question' => 'Which JSON failures decisions and evidence must be traced for \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'?',
        'answer' => 'throw on error: For JSON failures, explain throw on error with concrete evidence such as json_throw_on_error, jsonexception and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. shape validation: For JSON failures, explain shape validation with concrete evidence such as validate, shape and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. big integers: For JSON failures, explain big integers with concrete evidence such as json_bigint_as_string, string and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'. valid null: For JSON failures, explain valid null with concrete evidence such as null and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
      ),
      2 => 
      array (
        'question' => 'How should the team use JSON failures to resolve \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'?',
        'answer' => 'The team is implementing JSON failures and must resolve this concrete requirement: A downstream API returns malformed JSON and big integer IDs. How would you decode safely? Acceptance evidence covers throw on error, shape validation, big integers, valid null, so the review can distinguish the intended result from a superficially successful implementation. The answer must identify the owner, decision, and observable result.',
      ),
      3 => 
      array (
        'question' => 'What can fail in JSON failures while answering \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\', and which evidence confirms recovery?',
        'answer' => 'The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected. Recovery is complete only after the authoritative result and a repeatable regression check both confirm the guarantee.',
      ),
    ),
    'productionScenarios' => 
    array (
      0 => 
      array (
        'context' => 'The team is implementing JSON failures and must resolve this concrete requirement: A downstream API returns malformed JSON and big integer IDs. How would you decode safely? Acceptance evidence covers throw on error, shape validation, big integers, valid null, so the review can distinguish the intended result from a superficially successful implementation.',
        'decision' => 'Decode with JSON_THROW_ON_ERROR and catch JsonException at the boundary. Validate the decoded shape, required fields and types.',
        'constraints' => 'The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected.',
      ),
    ),
    'failureModes' => 
    array (
      0 => 
      array (
        'cause' => 'The JSON failures implementation answers \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\' without proving throw on error. The result can appear correct while valid null remains unverified, leaving the exact failure named by the question undetected.',
        'symptom' => 'The JSON failures guarantee no longer holds for the scenario.',
        'prevention' => 'Verify throw on error with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
        'recovery' => 'Restore the authoritative result and reconcile partial effects before retrying.',
        'monitoring' => 'Verify valid null with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
      ),
    ),
    'whenToUse' => 
    array (
      0 => 'Use JSON failures when its guarantee directly answers the stated production question and can be verified.',
    ),
    'whenNotToUse' => 
    array (
      0 => 'Do not add JSON failures when a simpler boundary satisfies the same requirement with less failure and operational cost.',
    ),
    'verificationChecklist' => 
    array (
      0 => 'Verify throw on error with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
      1 => 'Verify shape validation with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
      2 => 'Verify big integers with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
      3 => 'Verify valid null with a focused assertion, state query, log, metric, or reproducible operational check for JSON failures.',
    ),
    'codeExamples' => 
    array (
    ),
  ),
  'criteria' => 
  array (
    0 => 
    array (
      'label' => 'throw on error',
      'description' => 'For JSON failures, explain throw on error with concrete evidence such as json_throw_on_error, jsonexception and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
      'terms' => 
      array (
        0 => 'json_throw_on_error',
        1 => 'jsonexception',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'json_throw_on_error',
        ),
        1 => 
        array (
          0 => 'jsonexception',
        ),
      ),
      'weight' => 1,
    ),
    1 => 
    array (
      'label' => 'shape validation',
      'description' => 'For JSON failures, explain shape validation with concrete evidence such as validate, shape and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
      'terms' => 
      array (
        0 => 'validate',
        1 => 'shape',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'validate',
        ),
        1 => 
        array (
          0 => 'shape',
        ),
      ),
      'weight' => 1,
    ),
    2 => 
    array (
      'label' => 'big integers',
      'description' => 'For JSON failures, explain big integers with concrete evidence such as json_bigint_as_string, string and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
      'terms' => 
      array (
        0 => 'json_bigint_as_string',
        1 => 'string',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'json_bigint_as_string',
        ),
        1 => 
        array (
          0 => 'string',
        ),
      ),
      'weight' => 1,
    ),
    3 => 
    array (
      'label' => 'valid null',
      'description' => 'For JSON failures, explain valid null with concrete evidence such as null and connect that evidence to the decision \'A downstream API returns malformed JSON and big integer IDs. How would you decode safely?\'.',
      'terms' => 
      array (
        0 => 'null',
      ),
      'evidenceGroups' => 
      array (
        0 => 
        array (
          0 => 'null',
        ),
      ),
      'weight' => 1,
    ),
  ),
  'sourceKeys' => 
  array (
    0 => 'php-json',
    1 => 'php-manual',
    2 => 'laravel-docs',
  ),
);
