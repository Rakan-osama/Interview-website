<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class CurriculumTaxonomySeeder extends Seeder
{
    private const GROUPS = [
        'foundations-problem-solving' => 'Foundations and Problem Solving',
        'programming-construction' => 'Programming and Construction',
        'data-databases' => 'Data and Databases',
        'feature-design-architecture' => 'Feature Design and Architecture',
        'distributed-scalability' => 'Distributed Systems and Scalability',
        'security-privacy' => 'Security and Privacy',
        'testing-delivery' => 'Testing and Delivery',
        'production-operations' => 'Production Reliability and Operations',
        'professional-practice' => 'Engineering Judgment and Professional Practice',
    ];

    public function run(): void
    {
        $ids = [];
        foreach (self::GROUPS as $slug => $name) {
            $position = array_search($slug, array_keys(self::GROUPS), true);
            $existing = DB::table('categories')->where('slug', $slug)->first();
            $ids[$slug] = $existing?->id ?? (string) Str::ulid();
            DB::table('categories')->updateOrInsert(['slug' => $slug], [
                'id' => $ids[$slug], 'name' => $name, 'position' => $position,
                'created_at' => $existing?->created_at ?? now(), 'updated_at' => now(),
            ]);
        }
        foreach (DB::table('tracks')->get(['id', 'position']) as $track) {
            DB::table('tracks')->where('id', $track->id)->update(['category_id' => $ids[$this->groupFor((int) $track->position)]]);
        }
    }

    private function groupFor(int $position): string
    {
        if ($position <= 18 || $position === 24) return 'programming-construction';
        if (in_array($position, [20, 30, 36], true)) return 'data-databases';
        if (in_array($position, [21, 35, 54, 57], true)) return 'security-privacy';
        if (in_array($position, [22, 34, 62], true)) return 'testing-delivery';
        if (in_array($position, [19, 29, 32, 55, 56], true)) return 'distributed-scalability';
        if (in_array($position, [33], true)) return 'production-operations';
        if (in_array($position, [37, 61], true)) return 'professional-practice';
        if (($position >= 38 && $position <= 53) || in_array($position, [31, 58, 59, 60], true)) return 'feature-design-architecture';
        return 'foundations-problem-solving';
    }
}
