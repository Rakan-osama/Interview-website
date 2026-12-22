@props(['row','score'=>null])
@php
    $track = $row['track'];
    $percent = (int) floor($row['progress'] * 100);
    $icons = [
        'laravel-configuration'=>'sliders', 'laravel-routing'=>'signpost-split', 'laravel-packages'=>'box-seam',
        'laravel-blade'=>'filetype-html', 'laravel-collections'=>'collection', 'laravel-authorization'=>'person-check',
        'laravel-localization'=>'translate', 'laravel-validation'=>'clipboard-check', 'laravel-middleware'=>'funnel',
        'laravel-service-container'=>'boxes', 'laravel-sessions'=>'person-badge', 'laravel-migrations'=>'database-up',
        'laravel-events'=>'broadcast', 'laravel-http-client'=>'send', 'laravel-notifications'=>'bell',
        'laravel-eloquent'=>'database-gear', 'laravel-deployment'=>'rocket-takeoff', 'laravel-artisan'=>'terminal-fill',
        'php-runtime'=>'cpu', 'ai-assisted'=>'stars', 'requirements'=>'card-checklist', 'wallet'=>'wallet2',
        'patterns-creational'=>'plus-square', 'patterns-structural'=>'diagram-2', 'patterns-behavioral'=>'arrows-move',
        'marketplace'=>'shop', 'multi-tenant'=>'buildings', 'ecommerce'=>'cart', 'operating-systems'=>'motherboard',
        'data-structures'=>'diagram-3', 'data-contracts'=>'file-earmark-binary', 'approval'=>'clipboard2-check',
        'database-performance'=>'speedometer', 'git-debugging'=>'bug', 'sql-data-modeling'=>'table',
        'reliability'=>'activity', 'distributed'=>'hdd-network', 'top-up'=>'cash-stack', 'refunds'=>'arrow-return-left',
        'sql|database|eloquent|migration|warehouse' => 'database', 'cache|redis' => 'lightning-charge',
        'security|auth|identity|session' => 'shield-lock', 'network|http|api' => 'globe2',
        'git|deployment|delivery' => 'git', 'test|quality|correctness' => 'check2-square',
        'payments|billing|wallet|refund|top-up' => 'credit-card', 'queue|notification|event|messaging' => 'envelope',
        'architecture|system|design|structure|solid|oop' => 'diagram-3', 'search' => 'search',
        'booking|scheduling' => 'calendar3', 'storage|upload|import' => 'folder2-open',
        'scaling|capacity|performance' => 'speedometer2', 'php|artisan|tooling' => 'terminal',
        'laravel' => 'layers', 'communication|practice' => 'chat-square-text',
    ];
    $icon = collect($icons)->first(fn ($value,$pattern) => preg_match('/'.$pattern.'/', $track->track), 'braces');
    $review = $row['state'] === 'finished';
    $finance = $track->track === \App\Services\FintechCurriculum::SLUG;
    $url = ($review || $finance) ? route('tracks.show',$track->track) : route('lessons.show',[$track->track,$row['target']->slug]);
@endphp
<x-card class="track-card" data-domain="{{ $track->domain_key }}" data-track="{{ $track->track }}">
    <div class="track-domain">@if($finance) @include('fintech.mark') @else <i class="bi bi-{{ $icon }}" aria-hidden="true"></i> @endif {{ $row['levels'] ?: 'Unassigned' }}</div>
    <h3>{{ $track->name }}</h3>
    <p class="muted">{{ Str::limit($track->description, 122) }}</p>
    <div class="mt-auto">
        @if($score)
            <div class="small mb-2"><i class="bi bi-graph-up me-1"></i> Quiz accuracy · {{ round($score->score, 1) }}% ({{ $score->attempts }} attempts)</div>
        @endif

        <div class="d-flex justify-content-between muted"><span>{{ $row['completed'] }} / {{ $row['total'] }} {{ $finance ? 'core lessons' : 'lessons' }}</span><strong>{{ $percent }}%</strong></div>
        <x-progress class="mt-2 mb-3" :percent="$percent" :label="$track->name" />
        <a href="{{ $url }}" class="stretched-link fw-semibold text-decoration-none">
            {{ $finance ? 'Explore roadmap' : ['new'=>'Start Learning','started'=>'Continue Learning','finished'=>'Review'][$row['state']] }}
            <span class="visually-hidden">{{ $track->name }}</span><i class="bi bi-arrow-right float-end" aria-hidden="true"></i>
        </a>
    </div>
</x-card>
