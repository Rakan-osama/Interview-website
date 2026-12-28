@php
    $icons = [
        'data-structures'=>'stack', 'problem-solving'=>'code-slash', 'correctness'=>'calculator',
        'operating-systems'=>'cpu', 'oop'=>'box', 'solid'=>'shield-check', 'abstraction'=>'intersect',
        'php-fundamentals'=>'filetype-php', 'patterns'=>'layers', 'fintech'=>'bank',
        'laravel-configuration'=>'sliders', 'laravel-routing'=>'signpost-split', 'laravel-packages'=>'box-seam',
        'laravel-blade'=>'filetype-html', 'laravel-collections'=>'collection', 'laravel-authorization'=>'person-check',
        'laravel-localization'=>'translate', 'laravel-validation'=>'clipboard-check', 'laravel-middleware'=>'funnel',
        'laravel-service-container'=>'boxes', 'laravel-sessions'=>'person-badge', 'laravel-migrations'=>'database-up',
        'laravel-events'=>'broadcast', 'laravel-http-client'=>'send', 'laravel-notifications'=>'bell',
        'laravel-eloquent'=>'database-gear', 'laravel-deployment'=>'rocket-takeoff', 'laravel-artisan'=>'terminal-fill',
        'php-runtime'=>'cpu', 'ai-assisted'=>'stars', 'requirements'=>'card-checklist', 'wallet'=>'wallet2',
        'patterns-creational'=>'plus-square', 'patterns-structural'=>'diagram-2', 'patterns-behavioral'=>'arrows-move',
        'marketplace'=>'shop', 'multi-tenant'=>'buildings', 'ecommerce'=>'cart', 
        'data-contracts'=>'file-earmark-binary', 'approval'=>'clipboard2-check',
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
@endphp
<span class="tc-icon" aria-hidden="true"><i class="bi bi-{{ $icon }}"></i></span>
