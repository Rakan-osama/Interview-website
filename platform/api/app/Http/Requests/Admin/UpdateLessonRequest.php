<?php

namespace App\Http\Requests\Admin;

use App\Rules\EnglishAuthoredContent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('lesson')) ?? false;
    }

    public function rules(): array
    {
        $english = new EnglishAuthoredContent;

        return [
            'version' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255', $english],
            'objective' => ['nullable', 'string', 'max:5000', $english],
            'explanation' => ['required', 'string', 'max:100000', $english],
            'plain_explanation' => ['nullable', 'string', 'max:100000', $english],
            'practical_example' => ['nullable', 'string', 'max:100000', $english],
            'interview_question' => ['required', 'string', 'max:10000', $english],
            'model_answer' => ['required', 'string', 'max:100000', $english],
            'code' => ['nullable', 'string', 'max:100000', $english],
            'reference_solution' => ['nullable', 'string', 'max:100000', $english],
            'common_mistake' => ['nullable', 'string', 'max:50000', $english],
            'pitfall' => ['nullable', 'string', 'max:50000', $english],
            'learning_content' => ['required', 'array'],
            'learning_content.schemaVersion' => ['required', 'integer', 'in:2'],
            'learning_content.contentRevision' => ['required', 'integer', 'min:2'],
            'learning_content.depth' => ['required', Rule::in(['full', 'brief'])],
            'learning_content.readingMinutes' => ['required', 'integer', 'min:4', 'max:20'],
            'learning_content.brief' => ['required', 'string', 'max:20000', $english],
            'learning_content.definition' => ['required', 'string', 'max:50000', $english],
            'learning_content.overview' => ['required', 'array'],
            'learning_content.overview.summary' => ['required', 'string', 'max:20000', $english],
            'learning_content.overview.whyItMatters' => ['required', 'string', 'max:20000', $english],
            'learning_content.overview.learningOutcome' => ['required', 'string', 'max:20000', $english],
            'learning_content.focusPoints' => ['required', 'array', 'min:4', 'max:6'],
            'learning_content.focusPoints.*.id' => ['required', 'string', 'max:64'],
            'learning_content.focusPoints.*.title' => ['required', 'string', 'max:255', $english],
            'learning_content.focusPoints.*.explanation' => ['required', 'string', 'max:10000', $english],
            'learning_content.sections' => ['required', 'array', 'min:5'],
            'learning_content.sections.*.id' => ['required', 'string', 'max:64', 'distinct'],
            'learning_content.sections.*.title' => ['required', 'string', 'max:255', $english],
            'learning_content.sections.*.paragraphs' => ['required', 'array', 'min:1'],
            'learning_content.sections.*.paragraphs.*' => ['required', 'string', 'max:10000', $english],
            'learning_content.artifacts' => ['required', 'array', 'min:1'],
            'learning_content.artifacts.*.language' => ['required', 'string', 'max:32'],
            'learning_content.artifacts.*.content' => ['required', 'string', 'max:100000', $english],
            'learning_content.artifacts.*.walkthrough' => ['required', 'array', 'min:3'],
            'learning_content.artifacts.*.expectedResult' => ['required', 'string', 'max:20000', $english],
            'learning_content.quickChecks' => ['required', 'array', 'size:4'],
            'learning_content.quickChecks.*.id' => ['required', 'string', 'max:64', 'distinct'],
            'learning_content.quickChecks.*.question' => ['required', 'string', 'max:2000', $english],
            'learning_content.quickChecks.*.answer' => ['required', 'string', 'max:5000', $english],
            'learning_content.deepDives' => ['required', 'array', 'min:1'],
            'learning_content.glossary' => ['required', 'array'],
            'learning_content.guidedQuestions' => ['required', 'array', 'size:4'],
            'learning_content.guidedQuestions.*.question' => ['required', 'string', 'max:2000', $english],
            'learning_content.guidedQuestions.*.answer' => ['required', 'string', 'max:20000', $english],
            'content_depth' => ['required', Rule::in(['full', 'brief'])],
            'retired' => ['sometimes', 'boolean'],
            'superseded_by_lesson_id' => ['nullable', 'ulid', 'exists:lessons,id'],
            'retirement_reason' => ['nullable', 'string', 'max:5000', $english],
            'criteria' => ['required', 'array', 'min:1'],
            'criteria.*.label' => ['required', 'string', 'max:255', $english],
            'criteria.*.description' => ['required', 'string', 'max:2000', $english],
            'criteria.*.terms' => ['required', 'array'],
            'criteria.*.terms.*' => ['string', 'max:255', $english],
            'criteria.*.evidence_groups' => ['required', 'array', 'min:1'],
            'criteria.*.evidence_groups.*' => ['array', 'min:1'],
            'criteria.*.evidence_groups.*.*' => ['string', 'max:255', $english],
            'criteria.*.weight' => ['required', 'integer', 'min:1', 'max:100'],
        ];
    }
}
