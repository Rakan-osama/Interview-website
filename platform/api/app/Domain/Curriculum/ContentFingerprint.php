<?php

namespace App\Domain\Curriculum;

use Illuminate\Support\Facades\DB;

final class ContentFingerprint
{
    public const TABLES = ['lesson' => 'lessons', 'concept' => 'concepts', 'guide' => 'feature_guides', 'project' => 'projects', 'resource' => 'resources'];

    public static function for(string $type, string $id): string
    {
        $row = (array) DB::table(self::TABLES[$type])->where('id', $id)->first();
        unset($row['id'], $row['version'], $row['created_at'], $row['updated_at']);
        if ($type === 'lesson') {
            $row['guided'] = GuidedLesson::find($row['legacy_key'] ?? null);
            $row['metadata'] = CurriculumMetadata::for($row['legacy_key']);
            if ($diagram = FocusedDesign::visual((string) $row['legacy_key'])) {
                $row['focused_visual'] = $diagram;
            }
            if ($ids = $row['guided']['teaching']['visualIds'] ?? []) {
                $row['authored_visuals'] = array_values(array_filter(WalletTeaching::visuals(), fn ($visual) => in_array($visual['id'], $ids, true)));
            }
        }
        if ($type === 'guide') {
            $row['sections'] = DB::table('guide_sections')->where('feature_guide_id', $id)->orderBy('position')->get(['title', 'type', 'content'])->all();
            if (($row['slug'] ?? null) === 'wallet') {
                $row['authored_visuals'] = WalletTeaching::visuals();
            }
        }
        $row['sources'] = DB::table('content_source_links')->join('content_sources', 'content_sources.id', '=', 'content_source_links.content_source_id')
            ->where('resource_type', $type)->where('resource_id', $id)->orderBy('source_key')
            ->get(['source_key', 'url', 'applicable_version', 'section_locator'])->all();

        return hash('sha256', json_encode($row, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }

    public static function reviewStatus(string $type, string $id): string
    {
        $review = DB::table('content_reviews')->where('resource_type', $type)->where('resource_id', $id)->first();
        if (! $review) {
            return 'draft';
        }

        return hash_equals($review->content_hash, self::for($type, $id)) ? $review->status : 'needs_update';
    }
}
