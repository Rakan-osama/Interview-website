<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $skills = ['PHP', 'Laravel', 'SQL', 'Testing', 'Security', 'System Design'];
        DB::table('skills')->upsert(
            array_map(fn ($name) => ['name' => $name], $skills),
            ['name'], ['name']
        );
    }
}
