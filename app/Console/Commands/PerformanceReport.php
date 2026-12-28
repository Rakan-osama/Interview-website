<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class PerformanceReport extends Command
{
    protected $signature = 'performance:report {--requests : Show individual requests instead of route totals}';
    protected $description = 'Summarize local request timings from the retained performance logs';

    public function handle(): int
    {
        $groups = [];
        foreach (glob(storage_path('logs/performance-*.log')) as $file) {
            foreach (File::lines($file) as $line) {
                if (!str_contains($line, 'request {')) {
                    continue;
                }
                $row = json_decode(substr($line, strpos($line, 'request {') + 8), true);
                if (!isset($row['ms'], $row['id'])) {
                    continue;
                }
                $route = $row['method'].' '.($row['route'] ?? '(unmatched)');
                if ($this->option('requests')) {
                    $this->line(sprintf('%s %s %d %s  %.2f ms  %d queries (%.2f ms)',
                        substr($line, 1, 19), $row['id'], $row['status'], $route, $row['ms'], $row['queries'], $row['db_ms'])
                        .(isset($row['dispatch_ms']) ? sprintf('  dispatch %.2f ms', $row['dispatch_ms']) : '')
                        .(isset($row['worker_pid']) ? '  PID '.$row['worker_pid'] : ''));
                }
                $groups[$route][] = $row['ms'];
            }
        }
        if (!$groups) {
            $this->info('No timings recorded. Enable PERFORMANCE_TRACING=true locally and visit the site.');
        } elseif (!$this->option('requests')) {
            $rows = collect($groups)->map(function ($times, $route) {
                sort($times);
                $n = count($times);
                return [$route, $n, $times[(int) ceil($n * .5) - 1], $times[(int) ceil($n * .95) - 1], end($times)];
            })->sortByDesc(3);
            $this->table(['Route', 'Hits', 'p50 ms', 'p95 ms', 'Max ms'], $rows->values()->all());
        }

        return self::SUCCESS;
    }
}
