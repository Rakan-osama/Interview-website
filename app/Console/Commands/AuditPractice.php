<?php

namespace App\Console\Commands;

use App\Models\Lesson;
use App\Services\FintechCurriculum;
use App\Support\CodeLanguage;
use App\Support\PracticeIdeas;
use App\Support\PracticePresentation;
use Illuminate\Console\Command;

class AuditPractice extends Command
{
    protected $signature = 'practice:audit';
    protected $description = 'Check all active lessons against the reviewed practice objectives';

    public function handle(PracticeIdeas $catalog): int
    {
        $counts = ['lessons'=>0, 'sources'=>0, 'Thinking'=>0, 'Coding'=>0, 'MCQ'=>0, 'mixed'=>0];
        $errors = [];
        $lessons = Lesson::whereNull('retired_at')->with([
            'group.track',
            'variants'=>fn ($q) => $q->whereNull('withdrawal_reason')
                ->whereNull('duplicate_of_variant_id')->with('question'),
        ])->lazyById(50);
        foreach ($lessons as $lesson) {
            $counts['lessons']++;
            $track = $lesson->group->track;
            $inventory = [];
            $active = 0;
            $sources = $lesson->variants->all();
            if ($track->slug !== FintechCurriculum::SLUG && filled($lesson->article['interview_question'] ?? null)) {
                $sources[] = null;
            }
            foreach ($sources as $variant) {
                $key = $variant ? 'v:'.$variant->source_key : 'l:'.$lesson->source_key;
                $card = PracticePresentation::card($track, $lesson, $variant);
                if ($card['type'] !== 'MCQ') {
                    $inventory[$key] = $card['prompt'];
                }
                $counts['sources']++;
                if ($catalog->archived($lesson, $variant)) {
                    continue;
                }
                $counts[$card['type']]++;
                $active++;
                $counts['mixed'] += (int) $card['explain'];
                if ($card['type'] === 'MCQ') {
                    continue;
                }
                $answer = PracticePresentation::solution($track, $lesson, $variant);
                if (blank($answer['direct'] ?? null)) {
                    $errors[] = "$key needs an explanation";
                }
                if ($card['type'] === 'Coding') {
                    if (blank($card['starter']) || blank($answer['code'] ?? null)
                        || trim($card['starter']) === trim($answer['code'] ?? '')
                        || !CodeLanguage::mode($card['language'], '')) {
                        $errors[] = "$key needs a starter, language and distinct solution";
                    }
                } elseif (preg_match('/^(implement |fix the (code|function)|write (an? |the )?(php|sql|pest |executable |regression test)|redesign the (class|fixture))/i', $card['prompt'])) {
                    $errors[] = "$key needs a coding editor";
                }
            }
            try {
                foreach ($catalog->validateLesson($lesson->source_key, $inventory) as $warning) {
                    $this->warn($warning);
                }
                if (!$active) {
                    $errors[] = "No active exercises in $lesson->slug";
                } elseif ($active === 1 && count($sources) > 1) {
                    $this->warn("Review reduction to a single exercise in $lesson->slug");
                }
            } catch (\RuntimeException $e) {
                $errors[] = $e->getMessage();
            }
        }
        $this->info(json_encode($counts));
        foreach ($errors as $error) {
            $this->error($error);
        }

        return $errors ? self::FAILURE : self::SUCCESS;
    }
}
