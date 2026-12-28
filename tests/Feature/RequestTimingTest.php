<?php

namespace Tests\Feature;

use App\Support\RequestTiming;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class RequestTimingTest extends TestCase
{
    public function test_dispatch_timing_is_distinct_from_php_and_excludes_invalid_values(): void
    {
        config(['logging.channels.performance' => [
            'driver' => 'monolog', 'handler' => \Monolog\Handler\TestHandler::class,
        ]]);
        foreach (['t=1798494711750000', 'invalid', 't=1798494720000000'] as $i => $header) {
            $request = Request::create('/up');
            $request->server->set('REQUEST_TIME_FLOAT', 1798494711.875);
            $request->headers->set('X-Lab-Received', $header);
            $response = response('ok');
            (new RequestTiming())->finish(new RequestHandled($request, $response));
            $metrics = implode(', ', $response->headers->all('Server-Timing'));
            $this->assertSame($i === 0, str_contains($metrics, 'dispatch;dur=125'));
            if ($i !== 0) {
                $this->assertStringNotContainsString('dispatch;', $metrics);
            }
        }
    }

    public function test_tracing_is_opt_in_and_does_not_log_sql_bindings_or_urls(): void
    {
        $this->get('/up')->assertOk()->assertHeaderMissing('Server-Timing')->assertHeaderMissing('X-Request-ID');
        $request = Request::create('/reset-password/private-token?q=secret');
        $response = response('', 404);
        $timing = new RequestTiming();
        foreach ([1, 55] as $time) {
            $timing->query(new QueryExecuted("select 'private-sql', ?", ['private-value'], $time, DB::connection()));
        }
        $timing->lazyLoad('App\Models\Note', 'tags');
        config(['logging.channels.performance' => [
            'driver' => 'monolog', 'handler' => \Monolog\Handler\TestHandler::class,
        ]]);
        $handler = Log::channel('performance')->getLogger()->getHandlers()[0];
        $timing->finish(new RequestHandled($request, $response));
        $row = $handler->getRecords()[0]->context;
        $this->assertSame(404, $row['status']);
        $this->assertSame(2, $row['queries']);
        $this->assertEquals(56, $row['db_ms']);
        $this->assertEquals(55, $row['max_query_ms']);
        $this->assertCount(1, $row['repeated_or_slow']);
        $this->assertSame(['Note.tags' => 1], $row['lazy_loads']);
        $this->assertStringNotContainsString('private-', json_encode($row));
        $this->assertStringNotContainsString('secret', json_encode($row));
        $this->assertMatchesRegularExpression('/^[0-9a-f]{24}$/', $response->headers->get('X-Request-ID'));
        $this->assertStringContainsString('db;dur=56', $response->headers->get('Server-Timing'));
    }
}
