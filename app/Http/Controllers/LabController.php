<?php

namespace App\Http\Controllers;

use App\Support\LabQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\Process\Process;

class LabController extends Controller
{
    public function show(Request $request): View
    {
        $request->validate(['program' => 'nullable|integer|between:0,3']);

        return view('practice.lab', ['programs' => $this->programs(), 'selected' => $request->query('program')]);
    }

    public function run(Request $request, LabQuery $parser): View|\Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'action' => 'required|in:select,explain,analyze,reset,transaction,php',
            'query' => 'nullable|string|max:1024',
            'program' => 'required_if:action,php|integer|between:0,3',
        ]);
        if ($request->expectsJson()) {
            abort_unless($data['action'] === 'select', 422);
        }
        $programs = $this->programs();
        $query = $data['query'] ?? '';
        $selected = $data['action'] === 'php' ? $data['program'] : null;
        $lock = Cache::lock('practice-lab', 15);
        abort_unless($lock->get(), 429, 'Another exercise is running.');
        $rows = [];
        try {
            $action = $data['action'];
            if ($action === 'php') {
                $program = $programs[$data['program']];
                $approved = [
                    'two-sum-with-stable-indices-0' => '2f0f9f0481eae85a33ef48f227bae9350a94de0908c587f97fc9b3b6ebef77e2',
                    'zend-zval-copy' => '9ae12fa41e6604b3f73eee964d24c65f67f4dd8fbba28fd494f5889022490b80',
                    'minimum-coins-dp' => 'b13fef98625890c486891d093558f715c1a6d20355c2bd42d2efee3d402c61f5',
                    'two-pointer-pair' => 'ff1588c6143bd09d0eb353225da6e0c856b3f4e95d0be0ed4b2ba9905e1d4661',
                ];
                if (hash('sha256', $program['code']) !== $approved[$program['slug']]) {
                    throw new \RuntimeException();
                }
                $fixture = tempnam(storage_path('framework'), 'exercise-');
                if (!$fixture || file_put_contents($fixture, $program['code']) !== strlen($program['code'])) {
                    throw new \RuntimeException();
                }
                $process = new Process([config('app.lab_php'), '-n', '-d', 'memory_limit=32M', '-d', 'max_execution_time=2', $fixture]);
                $process->setWorkingDirectory(storage_path('framework'));
                $process->setTimeout(min(5, max(0.001, (float) config('app.lab_timeout', 5))));
                $bytes = 0;
                $process->mustRun(function ($stream, $chunk) use (&$bytes) {
                    $bytes += strlen($chunk);
                    if ($bytes > 131072) {
                        throw new \LengthException();
                    }
                });
                $output = str_replace("\r\n", "\n", trim($process->getOutput()));
                if (isset($program['cases'])) {
                    $actual = explode("\n", $output);
                    foreach ($program['cases'] as $index => [$input, $expected]) {
                        $rows[] = ['Input' => $input, 'Expected' => $expected, 'Actual' => $actual[$index] ?? 'Missing'];
                    }
                } else {
                    $rows[] = ['Expected' => $program['expected'], 'Actual' => $output];
                }
                $status = $output === $program['expected'] ? 'Fixture passed.' : 'Fixture failed.';
            } elseif ($action === 'reset') {
                DB::transaction(function () {
                    DB::table('lab_sales')->delete();
                    DB::table('lab_sales')->insert(require database_path('content/lab-sales.php'));
                });
                $status = 'Restored the four synthetic sales.';
            } elseif ($action === 'transaction') {
                DB::beginTransaction();
                try {
                    DB::table('lab_sales')->where('id', 1)->increment('cents', 50);
                    $rows[] = ['Inside transaction' => DB::table('lab_sales')->where('id', 1)->value('cents')];
                } finally {
                    DB::rollBack();
                }
                $rows[0]['After rollback'] = DB::table('lab_sales')->where('id', 1)->value('cents');
                $status = 'Rolled back the controlled update.';
            } else {
                [$sql, $bindings] = $parser->compile($query);
                $prefix = match ($action) {
                    'explain' => 'EXPLAIN ',
                    'analyze' => 'ANALYZE ',
                    default => '',
                };
                $connection = DB::connection('lab');
                $connection->statement("SET SESSION sql_mode='STRICT_TRANS_TABLES,ONLY_FULL_GROUP_BY'");
                $rows = array_map(fn ($row) => (array) $row, $connection->select($prefix.$sql, $bindings));
                $values = array_map('array_values', $rows);
                $ordered = str_ends_with($sql, ' ORDER BY id LIMIT 200');
                $status = $action === 'select'
                    ? ($ordered && $values === [[250], [250], [null], [100]] ? 'Result matches the exercise.' : 'Check values, duplicates and order.')
                    : 'MariaDB '.strtoupper($action);
            }
            if (strlen(json_encode($rows, JSON_THROW_ON_ERROR)) > 131072) {
                throw new \LengthException();
            }
        } catch (\Symfony\Component\Process\Exception\ProcessTimedOutException) {
            $status = 'The approved exercise exceeded the execution time limit.';
        } catch (\LengthException) {
            $rows = [];
            $status = 'The result exceeded the output limit.';
        } catch (\InvalidArgumentException) {
            $status = 'Unsupported syntax. Use one SELECT from lab_sales with the listed columns and functions.';
        } catch (\Throwable $exception) {
            logger()->warning('Lab execution failure', ['action' => $action, 'error' => $exception::class, 'line' => $exception->getLine()]);
            $rows = [];
            $status = 'Exercise unavailable. Check the query, local runner and database permissions.';
        } finally {
            if (!empty($fixture) && is_file($fixture)) {
                unlink($fixture);
            }
            $lock->release();
        }

        if ($request->expectsJson()) {
            return isset($values) && count($values) === count($rows)
                ? response()->json(['rows' => $values])
                : response()->json(['message' => $status], 422);
        }

        return view('practice.lab', compact('programs', 'query', 'rows', 'status', 'selected', 'action'));
    }

    private function programs(): array
    {
        $lessons = json_decode(file_get_contents(database_path('content/extension-v1.json')), true, flags: JSON_THROW_ON_ERROR);

        $programs = array_values(array_filter($lessons, fn ($entry) => in_array($entry['slug'], [
            'zend-zval-copy', 'minimum-coins-dp', 'two-pointer-pair',
        ], true)));
        $batch = json_decode(file_get_contents(database_path('content/P05-B022.json')), true, flags: JSON_THROW_ON_ERROR);
        $pair = collect($batch)->firstWhere('slug', 'two-sum-with-stable-indices-0');
        $pair['cases'] = [
            ['[2,7,11,15], 9', '[0,1]'], ['[1,2,3], 10', 'null'], ['[3], 6', 'null'],
            ['[3,3], 6', '[0,1]'], ['[2,2,7,4], 9', '[0,2]'], ['[-2,6,9], 4', '[0,1]'],
        ];
        $pair['code'] = str_replace('[[[3], 6]', '[[[2, 7, 11, 15], 9], [[1, 2, 3], 10], [[3], 6]', $pair['code']);
        $pair['expected'] = implode("\n", array_column($pair['cases'], 1));
        $programs[] = $pair;

        return $programs;
    }
}
