<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Skill;
use App\Models\Track;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BookCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = json_decode(file_get_contents(database_path('content/book-catalog.json')), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($catalog): void {
            foreach ($catalog as $index => $entry) {
                $trackIds = Track::whereIn('slug', $entry['tracks'])->pluck('id');
                if ($trackIds->count() !== count($entry['tracks'])) {
                    throw new RuntimeException('Catalog book has an unknown track: '.$entry['key']);
                }
                $skillIds = array_map(fn (string $name) => Skill::firstOrCreate(['name' => $name])->id, $entry['skills']);
                $key = 'book:'.$entry['key'];
                $book = Book::where('source_key', $key)->first() ?? new Book;
                $book->forceFill(Arr::only($entry, [
                    'title', 'author', 'edition', 'publisher', 'publisher_url', 'page_count',
                    'level', 'summary', 'prerequisites', 'reason',
                ]) + [
                    'source_key' => $key,
                    'position' => $index + 1,
                    'reading_plan' => ['steps' => $entry['steps'], 'chapters' => $entry['chapters'] ?? []],
                ]);
                if (!$book->exists || $book->isDirty()) {
                    $book->save();
                }
                $book->tracks()->sync($trackIds);
                $book->skills()->sync($skillIds);
            }
        }, attempts: 3);
    }
}
