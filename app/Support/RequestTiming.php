<?php

namespace App\Support;

use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\Facades\Log;

final class RequestTiming
{
    private int $count = 0;
    private float $total = 0;
    private float $longest = 0;
    private array $queries = [];
    private array $lazyLoads = [];

    public function lazyLoad(string $model, string $relation): void
    {
        $key = class_basename($model).'.'.$relation;
        $this->lazyLoads[$key] = ($this->lazyLoads[$key] ?? 0) + 1;
    }

    public function query(QueryExecuted $event): void
    {
        $this->count++;
        $this->total += $event->time;
        $this->longest = max($this->longest, $event->time);
        // Keep only a fingerprint. Raw statements can contain user-supplied literals.
        $key = substr(hash('sha256', preg_replace('/\?(?:,\s*\?)+/', '?', $event->sql)), 0, 16);
        $this->queries[$key] ??= ['count' => 0, 'max_ms' => 0];
        $query = &$this->queries[$key];
        $query['count']++;
        $query['max_ms'] = max($query['max_ms'], $event->time);
        if (($query['count'] === 2 || $event->time >= 50) && !isset($query['source'])) {
            foreach (debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS) as $frame) {
                $file = $frame['file'] ?? '';
                if ($file !== __FILE__ && basename($file) !== 'AppServiceProvider.php' && str_starts_with($file, app_path().DIRECTORY_SEPARATOR)) {
                    $query['source'] = substr($file, strlen(app_path()) + 1).':'.$frame['line'];
                    break;
                }
            }
        }
    }

    public function finish(RequestHandled $event): void
    {
        $request = $event->request;
        $response = $event->response;
        $start = $request->server('REQUEST_TIME_FLOAT') ?? (defined('LARAVEL_START') ? LARAVEL_START : microtime(true));
        $duration = round(1000 * (microtime(true) - $start), 2);
        // Apache overwrites this header with the arrival time in microseconds.
        // The interval includes dispatch and PHP startup, not just time in a queue.
        $arrival = $request->headers->get('X-Lab-Received', '');
        $dispatch = null;
        if (preg_match('/^t=([0-9]{16})$/D', $arrival, $match)) {
            $elapsed = $start * 1000 - (int) $match[1] / 1000;
            if ($elapsed >= 0 && $elapsed < 120000) {
                $dispatch = round($elapsed, 2);
            }
        }
        $id = bin2hex(random_bytes(12));
        $db = round($this->total, 2);
        $response->headers->set('X-Request-ID', $id);
        $response->headers->set('Server-Timing', "app;dur=$duration, db;dur=$db, queries;desc=\"$this->count\"", false);
        if ($dispatch !== null) {
            $response->headers->set('Server-Timing', "dispatch;dur=$dispatch", false);
        }
        Log::channel('performance')->info('request', [
            'id' => $id, 'method' => $request->method(), 'route' => $request->route()?->uri(),
            'status' => $response->getStatusCode(), 'ms' => $duration, 'slow' => $duration >= 300,
            'dispatch_ms' => $dispatch, 'worker_pid' => getmypid(),
            'queries' => $this->count, 'db_ms' => $db, 'max_query_ms' => $this->longest,
            'peak_bytes' => memory_get_peak_usage(true),
            'lazy_loads' => $this->lazyLoads,
            'repeated_or_slow' => array_filter($this->queries, fn ($q) => $q['count'] > 1 || $q['max_ms'] >= 50),
        ]);
    }
}
