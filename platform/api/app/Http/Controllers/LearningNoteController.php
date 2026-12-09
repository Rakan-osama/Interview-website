<?php

namespace App\Http\Controllers;

use App\Domain\Learning\NoteDocument;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class LearningNoteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate(['page' => 'sometimes|integer|min:1|max:100000']);
        $notes = $this->withLessons($this->notes($request))
            ->orderByDesc('learning_notes.learning_date')->orderByDesc('learning_notes.updated_at')->orderByDesc('learning_notes.id')
            ->simplePaginate(30);

        return response()->json(['data' => [
            'items' => array_map($this->summary(...), $notes->items()),
            'nextPage' => $notes->hasMorePages() ? $notes->currentPage() + 1 : null,
        ]]);
    }

    public function show(Request $request, string $note): JsonResponse
    {
        $row = $this->withLessons($this->notes($request, $note), withDocument: true)->first();
        abort_if($row === null, 404);

        return response()->json(['data' => $this->detail($row)]);
    }

    public function save(Request $request, string $note): JsonResponse
    {
        $data = $request->validate([
            'title' => 'present|nullable|string|max:180',
            'date' => ['required', 'date_format:Y-m-d', 'regex:/^[1-9][0-9]{3}-/'],
            'lesson' => 'present|nullable|array:kind,id|required_array_keys:kind,id',
            'lesson.kind' => 'required_with:lesson|in:curriculum,custom',
            'lesson.id' => ['required_with:lesson', Rule::when($request->input('lesson.kind') === 'custom', 'uuid', 'ulid')],
            'document' => 'required|array',
            'version' => 'required|integer|min:0|max:4294967294',
            'saveId' => 'required|uuid',
        ]);
        $preview = NoteDocument::validate($data['document']);

        return DB::transaction(function () use ($request, $note, $data, $preview): JsonResponse {
            // Lock the account so concurrent first saves can agree on the same note ID.
            $this->lockAccount($request);
            $query = $this->notes($request, $note);
            $current = (clone $query)->first();
            $version = (int) $data['version'];

            if ($current && $current->last_save_id === $data['saveId']) {
                return $this->show($request, $note);
            }
            abort_if(($current ? (int) $current->version : 0) !== $version, 409, 'This note changed since you opened it.');

            [$lessonId, $customId] = $this->lessonIds($request, $data['lesson'], $current);
            $values = [
                'title' => $data['title'], 'learning_date' => $data['date'],
                'lesson_id' => $lessonId, 'custom_lesson_id' => $customId,
                'document' => json_encode($data['document'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'preview' => $preview, 'version' => $version + 1, 'last_save_id' => $data['saveId'], 'updated_at' => now(),
            ];
            if ($current) {
                $query->update($values);
            } else {
                $query->insert($values + ['id' => $note, 'user_id' => $request->user()->id, 'created_at' => now()]);
            }

            return $this->show($request, $note)->setStatusCode($current ? 200 : 201);
        }, 3);
    }

    public function destroy(Request $request, string $note): Response
    {
        $data = $request->validate(['version' => 'required|integer|min:1']);
        DB::transaction(function () use ($request, $note, $data): void {
            $this->lockAccount($request);
            $query = $this->notes($request, $note);
            $row = (clone $query)->first();
            abort_if($row === null, 404);
            abort_unless((int) $row->version === (int) $data['version'], 409, 'This note changed since you opened it.');
            $query->delete();
        }, 3);

        return response()->noContent();
    }

    public function customLessons(Request $request): JsonResponse
    {
        $lessons = $this->custom($request)->orderBy('title')->orderBy('id')->get(['id', 'title']);

        return response()->json(['data' => $lessons]);
    }

    public function createCustomLesson(Request $request): JsonResponse
    {
        $data = $request->validate(['id' => 'required|uuid', 'title' => 'required|string|max:180']);

        return DB::transaction(function () use ($request, $data): JsonResponse {
            $this->lockAccount($request);
            $existing = $this->custom($request)->where('id', $data['id'])->first(['id', 'title']);
            if ($existing) {
                return response()->json(['data' => $existing]);
            }
            abort_if(DB::table('note_custom_lessons')->where('id', $data['id'])->exists(), 409);
            DB::table('note_custom_lessons')->insert($data + ['user_id' => $request->user()->id]);

            return response()->json(['data' => $data], 201);
        }, 3);
    }

    private function notes(Request $request, ?string $id = null): Builder
    {
        return DB::table('learning_notes')->where('learning_notes.user_id', $request->user()->id)
            ->when($id !== null, fn (Builder $query) => $query->where('learning_notes.id', $id));
    }

    private function custom(Request $request): Builder
    {
        return DB::table('note_custom_lessons')->where('user_id', $request->user()->id);
    }

    private function lockAccount(Request $request): void
    {
        DB::table('users')->where('id', $request->user()->id)->lockForUpdate()->first(['id']);
    }

    private function lessonIds(Request $request, ?array $lesson, ?object $current): array
    {
        if ($lesson === null) {
            return [null, null];
        }

        $id = $lesson['id'];
        if ($lesson['kind'] === 'custom' && $this->custom($request)->where('id', $id)->exists()) {
            return [null, $id];
        }
        if ($lesson['kind'] === 'curriculum' && ($current?->lesson_id === $id
            || DB::table('lessons')->where('id', $id)->whereNull('retired_at')->exists())) {
            return [$id, null];
        }

        throw ValidationException::withMessages(['lesson' => 'Choose an available lesson or clear the lesson link.']);
    }

    private function withLessons(Builder $query, bool $withDocument = false): Builder
    {
        return $query->leftJoin('lessons', 'lessons.id', '=', 'learning_notes.lesson_id')
            ->leftJoin('tracks', 'tracks.id', '=', 'lessons.track_id')
            ->leftJoin('note_custom_lessons as custom', function ($join): void {
                $join->on('custom.id', '=', 'learning_notes.custom_lesson_id')->on('custom.user_id', '=', 'learning_notes.user_id');
            })->select(
                'learning_notes.id', 'learning_notes.title', 'learning_notes.preview', 'learning_notes.learning_date',
                'learning_notes.version', 'learning_notes.updated_at', 'lessons.id as curriculum_id', 'lessons.title as curriculum_title',
                'lessons.slug as lesson_slug', 'lessons.retired_at', 'tracks.slug as track_slug',
                'custom.id as custom_id', 'custom.title as custom_title',
            )->when($withDocument, fn (Builder $query) => $query->addSelect('learning_notes.document'));
    }

    private function summary(object $row): array
    {
        $lesson = match (true) {
            $row->curriculum_id !== null => [
                'kind' => 'curriculum', 'id' => $row->curriculum_id, 'title' => $row->curriculum_title,
                'href' => $row->retired_at === null ? "/tracks/{$row->track_slug}/lessons/{$row->lesson_slug}" : null,
            ],
            $row->custom_id !== null => ['kind' => 'custom', 'id' => $row->custom_id, 'title' => $row->custom_title, 'href' => null],
            default => null,
        };

        return [
            'id' => $row->id, 'title' => $row->title, 'date' => $row->learning_date, 'preview' => $row->preview,
            'version' => (int) $row->version, 'updatedAt' => Carbon::parse($row->updated_at)->toISOString(), 'lesson' => $lesson,
        ];
    }

    private function detail(object $row): array
    {
        return $this->summary($row) + ['document' => json_decode($row->document, associative: false, flags: JSON_THROW_ON_ERROR)];
    }
}
