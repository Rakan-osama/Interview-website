<?php
// Run against a seeded disposable SQLite database with APP_ENV=testing.
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\LibraryController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

require __DIR__.'/../platform/api/vendor/autoload.php';
$app = require __DIR__.'/../platform/api/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!$app->environment('testing') || DB::connection()->getDriverName() !== 'sqlite') {
    throw new LogicException('Use the SQLite test environment.');
}
$user = User::factory()->make();
$user->id = (string) Str::ulid();
$request = Request::create('/api/v1/tracks');
$request->setUserResolver(fn () => $user);
$catalog = app(CurriculumController::class);
$tracks = $catalog->tracks($request)->getData(true)['data'];
$seen = [];
foreach ($tracks as $track) {
    $slug = $track['slug'];
    $detail = $catalog->track($request, $slug)->getData(true)['data'];
    if ($detail['id'] !== $track['id']) throw new RuntimeException($slug);
    foreach ($detail['lessons'] as $lesson) {
        $path = "/tracks/$slug/lessons/".$lesson['slug'];
        $page = $catalog->lessonBySlug($request, $slug, $lesson['slug'])->getData(true)['data'];
        if (isset($seen[$path]) || $page['id'] !== $lesson['id'] || $page['canonicalPath'] !== $path
            || !$lesson['questionVersion']) throw new RuntimeException($path);
        $seen[$path] = true;
    }
}
if (!$seen || count($seen) !== DB::table('lessons')->whereNull('retired_at')->count()) {
    throw new RuntimeException('Published lessons missing from navigation.');
}
echo count($tracks).' tracks, '.count($seen)." lessons resolved.\n";
$library = app(LibraryController::class);
foreach (['concepts'=>'concept','feature_guides'=>'guide','projects'=>'project'] as $table=>$method) {
    $slugs = DB::table($table)->pluck('slug');
    foreach ($slugs as $slug) {
        $response = $method === 'project' ? $library->project($request, $slug) : $library->$method($slug);
        if (!$response->isSuccessful()) throw new RuntimeException("$table/$slug");
    }
    echo count($slugs)." $table resolved.\n";
}
