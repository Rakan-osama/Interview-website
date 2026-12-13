<?php

namespace App\Http\Controllers;

use App\Enums\QuestionType;
use App\Models\Lesson;
use App\Models\QuestionVariant;
use App\Models\Track;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(Track $track, Lesson $lesson): View
    {
        abort_if($lesson->retired_at !== null, 404);

        $questions = $lesson->questions()
            ->whereNotIn('type', [QuestionType::SingleChoice->value, QuestionType::MultipleChoice->value])
            ->whereHas('variants')
            ->with('variants:id,question_id')
            ->orderBy('position')->orderBy('id')
            ->paginate(12);

        return view('practice.index', compact('track', 'lesson', 'questions'));
    }

    public function show(Track $track, Lesson $lesson, QuestionVariant $variant): View
    {
        abort_if($lesson->retired_at !== null || $variant->question->type->isChoice(), 404);

        return view('practice.show', compact('track', 'lesson', 'variant'));
    }
}
