<?php

$framework = static fn (string $title, string $code, string $expected, string $walkthrough): array => [
    'title' => $title, 'language' => 'php', 'code' => $code, 'expected' => $expected,
    'walkthrough' => $walkthrough, 'runnable' => false,
];

return [
    '11-0' => [
        'teaching' => [
            'sections' => [
                ['title' => 'Turn a URL segment into a model', 'text' => 'Laravel can resolve a route segment into an Eloquent model when the declared parameter and typed argument match. By default it looks up the model’s route key. An unresolved model normally produces a 404 before the action runs.'],
                ['title' => 'A resolved record needs authorization too', 'text' => 'Parent-scoped binding can ensure that a child belongs to the parent from the URL. A policy still decides whether the current user may access the parent and child. Test a real child from another parent and an existing child the caller cannot see.'],
            ],
            'examples' => [
                $framework('Resolve a project by slug', <<<'PHP'
Route::get('/projects/{project:slug}', function (Project $project) {
    return ['id' => $project->id];
});
PHP, 'In a Laravel fixture with slug north, GET /projects/north returns that project’s ID. An unknown slug returns 404.', 'The route names slug as the lookup field. Run a feature test with one saved project and one nonexistent slug.'),
                $framework('Keep nested task lookup inside its project', <<<'PHP'
Route::get('/projects/{project}/tasks/{task:slug}', ShowTask::class)
    ->scopeBindings();
PHP, 'A task owned by another project does not resolve through this parent URL.', 'With Project::tasks() defined, seed two projects, give each a task, and request each task under the first project. The second request should be rejected by binding.'),
            ],
        ],
    ],
    '5-0' => [
        'teaching' => [
            'sections' => [
                ['title' => 'Count database trips as the input grows', 'text' => 'A loop that touches an unloaded relation can turn one query into one query plus another for every parent. The result can still look correct. Capture the SQL for two page sizes and compare the number of relation queries.'],
                ['title' => 'Fetch what the screen actually uses', 'text' => 'Eager-load related records if the response needs their fields. If it only needs a count, use a relationship count without materializing every child. Apply the same constraints and tenancy rules to the requested relation.'],
            ],
            'examples' => [
                $framework('Load authors and their published posts before iterating', <<<'PHP'
$authors = Author::query()
    ->with(['posts' => fn ($query) => $query->where('published', true)])
    ->orderBy('id')
    ->limit(10)
    ->get();
foreach ($authors as $author) {
    echo $author->name.' '.implode(', ', $author->posts->pluck('title')->all());
}
PHP, 'For a nonempty page, Eloquent fetches the authors and the needed posts in a bounded set of queries. Authors without qualifying posts still appear.', 'Use a test fixture with ten authors including one with only drafts. Assert output and measure how the query count changes when you set the limit to five.'),
                $framework('Count published posts without loading a collection', <<<'PHP'
$authors = Author::query()
    ->withCount(['posts as published_posts_count' => fn ($query) => $query->where('published', true)])
    ->orderBy('id')
    ->get();
echo $authors->first()->published_posts_count;
PHP, 'For a first author with two published posts and one draft, the displayed count is 2.', 'The count is already present on the result. The fixture can assert the number without evaluating the posts relation on each author.'),
            ],
        ],
    ],
];
