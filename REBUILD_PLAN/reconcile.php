<?php
// Read-only P02 reconciliation against the restored copy, using local XAMPP.
if (PHP_SAPI !== 'cli' || !in_array($argv[1] ?? '', ['backend_lab_p02_test','backend_lab'], true)) exit(2);
$db = new PDO("mysql:host=127.0.0.1;dbname={$argv[1]};charset=utf8mb4",'root','');
$db->exec('START TRANSACTION READ ONLY');
$reviewed = in_array('--reviewed', $argv, true);
$entries = [];
if ($reviewed) {
    $batches = json_decode(file_get_contents(__DIR__.'/../backend-lab/database/content/reviewed-batches.json'), true, flags: JSON_THROW_ON_ERROR);
    foreach ($batches as $batchId) {
        $batch = json_decode(file_get_contents(__DIR__."/../backend-lab/database/content/$batchId.json"), true, flags: JSON_THROW_ON_ERROR);
        foreach ($batch as $entry) {
            $entries[] = $entry + ['batch_id' => $batchId];
        }
    }
}
$supplementalCount = count(array_filter($entries, fn (array $entry): bool => isset($entry['track_source_key'])));
$curated = [];
if (in_array('--curated-questions', $argv, true)) {
    $batches = json_decode(file_get_contents(__DIR__.'/../backend-lab/database/content/curated-question-batches.json'), true, flags: JSON_THROW_ON_ERROR);
    foreach ($batches as $batch) {
        $curated = array_merge($curated, json_decode(file_get_contents(__DIR__."/../backend-lab/database/content/$batch.json"), true, flags: JSON_THROW_ON_ERROR));
    }
}
$curatedOptions = array_sum(array_map(fn (array $variant): int => count($variant['options'] ?? []), $curated));
$books = in_array('--book-catalog', $argv, true)
    ? json_decode(file_get_contents(__DIR__.'/../backend-lab/database/content/book-catalog.json'), true, flags: JSON_THROW_ON_ERROR)
    : [];
$skills = array_unique(array_merge(['PHP', 'Laravel', 'SQL', 'Testing', 'Security', 'System Design'], ...array_column($books, 'skills')));
function checkCount(string $query, int $expected=0): void {
    global $db;
    $actual = (int)$db->query(str_replace('old.', 'p00_20261213_interview_platform.', $query))->fetchColumn();
    if ($actual !== $expected) throw new RuntimeException("$query yielded $actual instead of $expected");
}
$counts=['domains'=>10,'tracks'=>83,'lesson_groups'=>83,'lessons'=>523 + $supplementalCount,'questions'=>15404,
'question_variants'=>15404 + count($curated),'question_options'=>27048 + $curatedOptions,'users'=>2,'notes'=>1,'tasks'=>1,
'draft_answers'=>12,'mcq_attempts'=>44,'mcq_attempt_question_option'=>45,'legacy_history'=>146,
'lesson_progress'=>0,'skills'=>count($skills)];
if ($books) {
    $counts += [
        'books' => count($books),
        'book_track' => array_sum(array_map(fn (array $book) => count($book['tracks']), $books)),
        'book_skill' => array_sum(array_map(fn (array $book) => count($book['skills']), $books)),
    ];
}
foreach($counts as $table=>$n)checkCount("SELECT COUNT(*) FROM $table",$n);
if ($books) {
    $bookQuery = $db->prepare('SELECT * FROM books WHERE source_key=?');
    $trackQuery = $db->prepare('SELECT t.slug FROM book_track p JOIN tracks t ON t.id=p.track_id WHERE p.book_id=?');
    $skillQuery = $db->prepare('SELECT s.name FROM book_skill p JOIN skills s ON s.id=p.skill_id WHERE p.book_id=?');
    foreach ($books as $index => $entry) {
        $bookQuery->execute(['book:'.$entry['key']]);
        $row = $bookQuery->fetch(PDO::FETCH_ASSOC);
        if (!$row || (int) $row['position'] !== $index + 1
            || json_decode($row['reading_plan'], true, flags: JSON_THROW_ON_ERROR) !== ['steps' => $entry['steps'], 'chapters' => $entry['chapters'] ?? []]) {
            throw new RuntimeException('Book plan or position mismatch '.$entry['key']);
        }
        foreach (['title','author','edition','publisher','publisher_url','page_count','level','summary','prerequisites','reason'] as $field) {
            if ((string) $row[$field] !== (string) $entry[$field]) throw new RuntimeException('Book field mismatch '.$entry['key'].' '.$field);
        }
        foreach (['tracks' => $trackQuery, 'skills' => $skillQuery] as $field => $query) {
            $query->execute([$row['id']]);
            $actual = $query->fetchAll(PDO::FETCH_COLUMN);
            sort($actual);
            sort($entry[$field]);
            if ($actual !== $entry[$field]) throw new RuntimeException('Book link mismatch '.$entry['key'].' '.$field);
        }
    }
    echo count($books)." books, {$counts['book_track']} track links and {$counts['book_skill']} skill links matched the catalog\n";
}
$keys=$db->query("SELECT table_name,column_name,referenced_table_name,referenced_column_name FROM information_schema.key_column_usage WHERE table_schema=database() AND referenced_table_name IS NOT NULL")->fetchAll(PDO::FETCH_NUM);
foreach($keys as [$child,$column,$parent,$id]){
    checkCount("SELECT COUNT(*) FROM $child c LEFT JOIN $parent p ON c.$column=p.$id WHERE c.$column IS NOT NULL AND p.$id IS NULL");
}
checkCount("SELECT COUNT(*) FROM lessons WHERE retired_at IS NOT NULL",25);
checkCount("SELECT COUNT(*) FROM lessons WHERE successor_id IS NOT NULL",8);
$join = "FROM old.lessons s JOIN lessons d ON d.source_key=s.id LEFT JOIN lessons n ON d.successor_id=n.id
 WHERE BINARY d.title=BINARY s.title AND (n.source_key <=> s.superseded_by_lesson_id)";
checkCount("SELECT COUNT(*) $join",523);
checkCount("SELECT COUNT(*) $join AND JSON_EXTRACT(d.article,'$.reviewed_batch') IS NULL
 AND BINARY JSON_UNQUOTE(JSON_EXTRACT(d.article,'$.model_answer'))=BINARY s.model_answer
 AND BINARY d.objective=BINARY s.objective",523-count($entries)+$supplementalCount);
foreach ($entries as $entry) {
    $query = $db->prepare("SELECT l.article,l.level,l.objective,l.title,g.source_key AS track_source_key
        FROM lessons l JOIN lesson_groups g ON g.id=l.lesson_group_id WHERE l.source_key=? AND l.slug=?");
    $query->execute([$entry['source_key'],$entry['slug']]);
    $row = $query->fetch(PDO::FETCH_ASSOC);
    $article = json_decode($row['article'] ?? '{}',true,flags:JSON_THROW_ON_ERROR);
    $content = json_decode($article['learning_content'] ?? '{}',true,flags:JSON_THROW_ON_ERROR);
    if (($article['reviewed_batch'] ?? null) !== $entry['batch_id'] || $row['level'] !== $entry['level']
        || (isset($entry['track_source_key']) && ($row['track_source_key'] !== $entry['track_source_key'] || $row['title'] !== $entry['title']))
        || $row['objective'] !== $entry['objective']
        || $article['model_answer'] !== $entry['answer'] || $article['interview_question'] !== $entry['question']
        || $article['reviewed_reference'] !== $entry['reference'] || $content['definition'] !== $entry['explanation']
        || $content['artifacts'][0]['content'] !== $entry['code'] || $content['artifacts'][0]['expectedResult'] !== $entry['expected']
        || $content['artifacts'][0]['language'] !== ($entry['language'] ?? 'php')) {
        throw new RuntimeException('Reviewed lesson differs from dataset '.$entry['slug']);
    }
}
checkCount("SELECT COUNT(*) FROM old.lesson_questions s JOIN question_variants v ON v.source_key=s.id JOIN questions q ON q.id=v.question_id JOIN lessons l ON l.id=q.lesson_id
 WHERE l.source_key=s.lesson_id AND q.source_key=s.id AND BINARY v.prompt=BINARY s.prompt AND BINARY v.answer=BINARY s.answer",15404);
checkCount("SELECT COUNT(*) FROM old.question_options s JOIN question_options o ON o.source_key=s.id JOIN question_variants v ON v.id=o.question_variant_id WHERE v.source_key=s.lesson_question_id AND BINARY o.text=BINARY s.text AND s.is_correct=o.is_correct",27048);
checkCount("SELECT COUNT(*) FROM old.users s JOIN users u ON s.id=u.source_key WHERE BINARY u.password=BINARY s.password AND u.email=s.email",2);
foreach(['notes'=>['learning_notes','document',1],'tasks'=>['study_tasks','title',1],'draft_answers'=>['draft_answers','answer',12]] as $dest=>[$src,$field,$n]){
    checkCount("SELECT COUNT(*) FROM old.$src s JOIN $dest d ON s.id=d.source_key JOIN users u ON u.id=d.user_id LEFT JOIN lessons l ON l.id=d.lesson_id WHERE u.source_key=s.user_id AND (l.source_key <=> s.lesson_id) AND (BINARY d.$field <=> BINARY s.$field)",$n);
}
checkCount("SELECT COUNT(*) FROM mcq_attempt_question_option p JOIN mcq_attempts a ON p.mcq_attempt_id=a.id JOIN question_options o ON p.question_option_id=o.id WHERE a.question_variant_id<>o.question_variant_id");
checkCount("SELECT COUNT(*) FROM old.reading_states");
checkCount("SELECT COUNT(*) FROM legacy_history WHERE kind='question_responses'",67);
if (in_array('--question-duplicates', $argv, true)) {
    $exact = json_decode(file_get_contents(__DIR__.'/../backend-lab/database/content/question-duplicates.json'), true, flags: JSON_THROW_ON_ERROR);
    $choices = json_decode(file_get_contents(__DIR__.'/../backend-lab/database/content/question-choice-equivalents.json'), true, flags: JSON_THROW_ON_ERROR);
    $written = json_decode(file_get_contents(__DIR__.'/../backend-lab/database/content/question-written-equivalents.json'), true, flags: JSON_THROW_ON_ERROR);
    $equivalent = $choices + $written;
    $expected = array_map(fn ($key) => $equivalent[$key] ?? $key, $exact + $equivalent);
    $actual = $db->query("SELECT duplicate.source_key, retained.source_key
        FROM question_variants duplicate JOIN question_variants retained ON retained.id=duplicate.duplicate_of_variant_id")->fetchAll(PDO::FETCH_KEY_PAIR);
    ksort($expected);
    ksort($actual);
    if ($actual !== $expected) throw new RuntimeException('Question duplicate links differ from published content');
    echo count($exact)." exact, ".count($choices)." equivalent choice and ".count($written)." equivalent written links matched the source mappings\n";
}
if ($curated) {
    $variantQuery = $db->prepare("SELECT v.id,v.prompt,v.answer,v.details,q.source_key AS question_source_key,q.type
        FROM question_variants v JOIN questions q ON q.id=v.question_id WHERE v.source_key=?");
    $optionsQuery = $db->prepare("SELECT text,is_correct,rationale FROM question_options WHERE question_variant_id=? ORDER BY position");
    foreach ($curated as $entry) {
        $variantQuery->execute(['curated:'.$entry['key']]);
        $row = $variantQuery->fetch(PDO::FETCH_ASSOC);
        $details = ['title' => $entry['title'], 'reference' => $entry['reference']] + ($entry['details'] ?? []);
        if (!$row || $row['prompt'] !== $entry['prompt'] || $row['question_source_key'] !== $entry['question_source_key']
            || $row['type'] !== $entry['type'] || json_decode($row['answer'], true) !== $entry['answer']
            || json_decode($row['details'], true) !== $details) throw new RuntimeException('Curated variant mismatch '.$entry['key']);
        $optionsQuery->execute([$row['id']]);
        $options = array_map(fn (array $option): array => [$option[0], (bool)$option[1], $option[2]], $optionsQuery->fetchAll(PDO::FETCH_NUM));
        if ($options !== ($entry['options'] ?? [])) throw new RuntimeException('Curated option mismatch '.$entry['key']);
    }
    echo count($curated)." curated variants and $curatedOptions options matched the content\n";
}
if (in_array('--question-withdrawals', $argv, true)) {
    $expected = json_decode(file_get_contents(__DIR__.'/../backend-lab/database/content/question-withdrawals.json'), true, flags: JSON_THROW_ON_ERROR);
    $stored = $db->query("SELECT source_key, withdrawal_reason FROM question_variants
        WHERE withdrawal_reason IS NOT NULL")->fetchAll(PDO::FETCH_KEY_PAIR);
    ksort($expected);
    ksort($stored);
    if ($stored !== $expected) throw new RuntimeException('Question withdrawals differ from published dispositions');
    echo count($stored)." withdrawn source variants matched the editorial manifest\n";
}
echo count($counts)." counts, ".count($keys)." FK checks, lesson, question, option, owner and history comparisons passed\n";
