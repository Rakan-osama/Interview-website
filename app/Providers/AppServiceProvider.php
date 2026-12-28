<?php

namespace App\Providers;

use App\Support\RequestTiming;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(\App\Support\PracticePresentation::class);
        $this->app->scoped(\App\Support\PracticeIdeas::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Pagination\Paginator::useBootstrapFive();
        if ($this->app->environment('testing')) {
            Model::preventLazyLoading();
        }
        if ($this->app->environment('local') && config('app.performance_tracing')) {
            $this->app->scoped(RequestTiming::class);
            Model::preventLazyLoading();
            Model::handleLazyLoadingViolationUsing(fn (Model $model, string $relation) =>
                app(RequestTiming::class)->lazyLoad($model::class, $relation));
            Event::listen(QueryExecuted::class, fn (QueryExecuted $event) => app(RequestTiming::class)->query($event));
            Event::listen(RequestHandled::class, fn (RequestHandled $event) => app(RequestTiming::class)->finish($event));
        }
    }
}
