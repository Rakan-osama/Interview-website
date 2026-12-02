<?php

$lab = require __DIR__.'/support/design-lab.php';
[, $exam] = require __DIR__.'/support/php-exercises.php';

$nestedReads = <<<'PHP'
    $report = [];
    foreach ($authors as $author) {
        $posts = rows($db, 'SELECT title FROM posts WHERE author_id = ? AND published = 1 ORDER BY id', [$author['id']], $queries);
        $report[$author['name']] = array_column($posts, 'title');
    }
    return $report;
PHP;
$batchRead = <<<'PHP'
    $posts = rows($db, 'SELECT author_id, title FROM posts WHERE published = 1 ORDER BY id', [], $queries);
    $titles = [];
    foreach ($posts as $post) {
        $titles[$post['author_id']][] = $post['title'];
    }
    $report = [];
    foreach ($authors as $author) {
        $report[$author['name']] = $titles[$author['id']] ?? [];
    }
    return $report;
PHP;

return [
    '5-0' => $lab(
        'N+1 happens when a list query is followed by one additional query per list item. A small page can hide the cost. Query count and returned rows are separate guarantees.',
        'Return every author and their published post titles with two queries, retaining authors with no published posts.',
        ['The first query fetches all authors.', 'The starter then executes one post query per author, including the author without published posts.', 'Fetch published posts in one query and group them by author ID. Build the same output with an explicit empty list where no group exists.', 'This fixture loads every author in its small table. A paginated application should fetch posts only for the page’s IDs and keep that result bounded. Laravel eager loading provides the equivalent relation-loading pattern.'],
        'Starter reads 4 queries. Fixed reads 2 and returns the same author report.', 'Move the post query out of the loop over authors and group the result by author ID.',
        <<<'PHP'
function rows(PDO $db, string $sql, array $params, int &$queries): array
{
    $queries++;
    $statement = $db->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}
function report(PDO $db, int &$queries): array
{
    $authors = rows($db, 'SELECT id, name FROM authors ORDER BY id', [], $queries);
    $report = [];
    foreach ($authors as $author) {
        $posts = rows($db, 'SELECT title FROM posts WHERE author_id = ? AND published = 1 ORDER BY id', [$author['id']], $queries);
        $report[$author['name']] = array_column($posts, 'title');
    }
    return $report;
}
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE authors (id INTEGER PRIMARY KEY, name TEXT UNIQUE NOT NULL)');
$db->exec('CREATE TABLE posts (id INTEGER PRIMARY KEY, author_id INTEGER NOT NULL, title TEXT NOT NULL, published INTEGER NOT NULL)');
$db->exec("INSERT INTO authors VALUES (1, 'Nora'), (2, 'Sam'), (3, 'Mina')");
$db->exec("INSERT INTO posts VALUES (1, 1, 'PHP Basics', 1), (2, 1, 'Draft', 0), (3, 1, 'SQL Tips', 1), (4, 2, 'Queues', 1)");
$queries = 0;
$result = report($db, $queries);
echo json_encode($result, JSON_THROW_ON_ERROR), PHP_EOL, "Queries: {$queries}", PHP_EOL;
PHP,
        $nestedReads, $batchRead,
        ['Query count is bounded' => '$queries === 2', 'Published posts remain ordered' => '$result["Nora"] === ["PHP Basics", "SQL Tips"]', 'Posts stay under their owner' => '$result["Sam"] === ["Queues"]', 'Author without posts remains visible' => '$result["Mina"] === []'],
        ['Laravel eager loading' => 'https://laravel.com/docs/12.x/eloquent-relationships#eager-loading', 'PDO SQLite' => 'https://www.php.net/manual/en/ref.pdo-sqlite.php'],
        '$authors = Author::query()->get(); foreach ($authors as $author) { render($author->posts); }',
        [
            ['Why can this loop make more database queries?', 'The posts relationship is loaded lazily on each unloaded author', 'Property access can trigger a separate relation lookup for each model.', 'The foreach language construct always queries the database', 'Traversal itself does not issue SQL.', 'The author query automatically loads all relationships', 'Relations must be loaded explicitly unless configured otherwise.'],
            ['Which change loads the relation in advance?', 'Author::query()->with("posts")->get()', 'Eager loading reads related rows in batches for the retrieved authors.', 'Call $author->posts twice', 'That does not prefetch work for the other authors.', 'Increase the HTTP timeout', 'That does not reduce the query count.'],
            ['What should be preserved when batching a published-post report?', 'The publication filter and authors with no matching posts', 'A faster query plan is correct only if the result contract survives.', 'Only the total number of authors', 'Incorrect titles or grouping could still go undetected.', 'Every draft title', 'Drafts are outside the stated report.'],
            ['There are eight authors, none with a preloaded relation. How many relevant queries does the shown lazy-loading path issue?', 'Nine', 'One retrieves authors and eight retrieve their related posts.', 'Eight', 'The author list also requires a query.', 'Two', 'That would describe the usual eager-loading version.'],
        ],
        ['Fix the report for a paginated list that should show published posts only.', 'Eager-load the posts relation with the published filter on the paginated Author query. Preserve authors with zero matching posts and group posts under the correct author.'],
        ['How would you detect a query-count regression while still checking correctness?', 'Measure relation and list queries on fixtures with two and eight authors under the same page size. Check that the query count does not grow per author and that each expected list, including an empty one, is unchanged.'],
    ) + ['exercise' => ['kind' => 'fixture', 'fileName' => 'author-posts.php', 'requirements' => 'PHP 8.3 or later with PDO SQLite enabled. The exercise uses an in-memory database.', 'runCommand' => 'php author-posts.php']],
    '8-4' => [
        'intro' => 'Backpressure is a signal that tells upstream work to slow down. A queue absorbs bursts temporarily, but sustained arrivals above the processing rate grow a backlog and raise latency.',
        'goal' => 'Choose an admission rate and overload response that lets the queue drain while protecting accepted work.',
        'starter' => "Arrival rate: 900 jobs/second\nSuccessful completion rate: 500 jobs/second\nPending jobs at the start: 1,200\nPending capacity: 2,000\nCurrent policy: accept all requests; producers retry immediately on timeout",
        'steps' => [
            'Use the rates in the same unit. The net growth is 900 minus 500, or 400 jobs per second.',
            'There are 800 queue slots left. At constant rates and ignoring jitter, they are used in two seconds.',
            'Limit admissions to 450 jobs per second while successful completions remain at 500. At those constant rates the backlog drains by 50 jobs per second.',
            'Return an explicit overload response for deferred work and use bounded backoff with jitter. Keep accepted-work latency visible as well as the number of rejected admissions.',
        ],
        'expected' => 'The original policy fills the queue in two seconds. A 450-per-second admission cap drains the initial backlog in 24 seconds if the completion rate stays at 500.',
        'hint' => 'Compare incoming jobs to successful completions first. Then use the signed difference to calculate how long the available capacity lasts.',
        'solution' => "Admit at most 450 jobs/second while the queue is backed up.\nPreserve accepted jobs. Return a retryable overload response for deferred submissions.\nCap retry attempts and add jitter. Track admitted rate, completion rate, pending count, and age of the oldest pending job.",
        'exercise' => ['kind' => 'artifact', 'label' => 'Inspect the overload snapshot', 'verification' => [
            'At steady rates, check that the admitted rate is below the successful completion rate and the pending count trends down.',
            'Hold worker capacity constant in a test and confirm the pending capacity is never exceeded under a burst.',
            'Verify that clients back off while overload persists and accepted work continues to complete.',
        ]],
        'sources' => [['title' => 'Google SRE on handling overload', 'url' => 'https://sre.google/sre-book/handling-overload/']],
        'questions' => $exam(
            "Image rendering: 800 new jobs/second, 400 completed/second, 600 pending, capacity 1,800. Producers retry timed-out calls immediately.",
            [
                ['What signal most directly tells whether the backlog can drain?', 'Admitted rate compared with successful completion rate', 'The difference gives the approximate pending growth or drain rate.', 'Only the number of configured workers', 'Some workers may be blocked or failing.', 'Only the average request duration', 'That does not establish the rate of pending work.'],
                ['What should overload handling do when the buffer is near capacity?', 'Limit admissions and tell deferred producers to retry with backoff', 'That bounds pending work and reduces retry amplification.', 'Queue unbounded work and acknowledge everything', 'Backlog and time to completion can grow indefinitely.', 'Ask all producers to retry immediately', 'This adds pressure during the same overloaded interval.'],
                ['Which metric helps distinguish a healthy short burst from stalled accepted work?', 'Age of the oldest pending job', 'It reveals whether accepted work is waiting longer even when the total count alone looks modest.', 'The application version string', 'It does not describe queue behavior.', 'The largest file name length', 'It does not measure scheduling delay.'],
                ['At the shown steady rates, how long until the buffer fills?', 'Three seconds', 'The 1,200 spare slots are used at 400 jobs per second.', 'One and a half seconds', 'That ignores the 400 jobs completed every second.', 'Six seconds', 'That does not use the observed net growth.'],
            ],
            ['Propose an initial admission and retry policy for this renderer.', 'Set admissions below 400 per second while the backlog drains, for example 350 per second. Preserve accepted jobs. Respond explicitly to deferred producers, require bounded retries with jitter, and observe successful completions and oldest pending age.'],
            ['Describe a load test that demonstrates the policy works during a sustained burst.', 'Drive 800 requests per second while successful capacity remains 400. Assert pending work remains bounded, backlog shrinks under the 350 admission cap, and deferred producers observe the documented overload response rather than all retrying simultaneously.'],
            kind: 'queue metrics',
            language: 'text',
        ),
    ],
];
