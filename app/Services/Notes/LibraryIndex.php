<?php
namespace App\Services\Notes;

use App\Models\Note;
use Illuminate\Support\Facades\DB;

final class LibraryIndex
{
    const STATUSES = [
        'new' => 'Not reviewed',
        'learning' => 'Learning',
        'revision' => 'Needs review',
        'mastered' => 'Mastered',
    ];
    const TYPES = [
        'text' => 'Text',
        'code' => 'Code',
        'table' => 'Table',
        'flowchart' => 'Flowchart',
        'diagram' => 'Diagram',
        'image' => 'Image',
        'question' => 'Interview question',
        'flashcard' => 'Flashcard',
    ];
    public static function sync(Note $note, array $content, Document $doc): void
    {
        $types = $languages = [];
        $walk = function ($node) use (&$walk, &$types, &$languages) {
            $data = $node['attrs']['data'] ?? [];
            $type = match ($node['type']) {
                'codePanel', 'terminal', 'jsonView' => 'code',
                'table', 'question', 'flashcard', 'text' => $node['type'],
                'diagram', 'mermaid' => 'diagram',
                'media' => 'image',
                default => null,
            };
            if ($type) {
                $types[$type] = true;
            }
            if (
                $type === 'diagram' &&
                ((($data['kind'] ?? 'Flowchart') === 'Flowchart' && $node['type'] === 'diagram') ||
                    preg_match('/^\s*(flowchart|graph)\b/i', $data['source'] ?? ''))
            ) {
                $types['flowchart'] = true;
            }
            if ($type === 'code') {
                $languages[
                    strtolower(
                        $data['language'] ??
                            match ($node['type']) {
                                'terminal' => 'bash',
                                'jsonView' => 'json',
                                default => 'php',
                            },
                    )
                ] = true;
            }
            foreach ($node['content'] ?? [] as $child) {
                $walk($child);
            }
        };
        $walk($content);
        foreach (
            [['note_content_types', 'type', $types], ['note_languages', 'language', $languages]]
            as [$table, $key, $values]
        ) {
            $rows = DB::table($table)->where('note_id', $note->id);
            $current = $rows->pluck($key)->all();
            $wanted = array_keys($values);
            if ($obsolete = array_diff($current, $wanted)) {
                (clone $rows)->whereIn($key, $obsolete)->delete();
            }
            if ($new = array_diff($wanted, $current)) {
                DB::table($table)->insert(array_map(fn($value) => ['note_id' => $note->id, $key => $value], array_values($new)));
            }
        }
        if (!$note->manual_review) {
            self::status($note, $doc);
        }
    }
    public static function status(Note $note, Document $doc, ?string $block = null): void
    {
        $ids = array_keys($doc->reviews);
        $states = !$ids ? collect() : DB::table('note_review_states')
            ->where('note_id', $note->id)
            ->whereIn('block_id', $ids)
            ->get();
        $known = $states->where('status', 'understood')->count();
        $status = $states->contains('status', 'revision')
            ? 'revision'
            : ($known === 0
                ? 'new'
                : ($known === count($ids)
                    ? 'mastered'
                    : 'learning'));
        $changes = ['review_status' => $status, 'manual_review' => false];
        if ($block) {
            $changes['last_reviewed_at'] = now();
            DB::table('note_review_history')->insert([
                'note_id' => $note->id,
                'status' => $status,
                'block_id' => $block,
                'created_at' => now(),
            ]);
        } elseif (!$note->last_reviewed_at && $status !== 'new') {
            $changes['last_reviewed_at'] = $states->max('updated_at');
        }
        DB::table('notes')->where('id', $note->id)->update($changes);
    }
    public static function reindex(Note $note, bool $apply): void
    {
        $content = Convert::existing($note);
        $doc = (new Document())->check($content);
        if (!$apply) {
            return;
        }
        DB::table('notes')
            ->where('id', $note->id)
            ->update(['search_text' => $doc->text(), 'summary' => $doc->summary()]);
        self::sync($note, $content, $doc);
    }
    public static function changed($ids): void
    {
        // Invalidate stale editor snapshots without recording a content edit.
        DB::table('notes')->whereIn('id', $ids)->increment('revision');
    }
}
