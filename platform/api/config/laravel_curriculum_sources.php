<?php

$chapters = [
    'lifecycle' => 'Request Lifecycle',
    'structure' => 'Directory Structure',
    'configuration' => 'Configuration',
    'routing' => 'Routing',
    'middleware' => 'Middleware',
    'validation' => 'Validation',
    'blade' => 'Blade Templates',
    'container' => 'Service Container',
    'providers' => 'Service Providers',
    'migrations' => 'Database Migrations',
    'eloquent' => 'Eloquent ORM',
    'collections' => 'Collections',
    'session' => 'HTTP Session',
    'authentication' => 'Authentication',
    'authorization' => 'Authorization',
    'filesystem' => 'Filesystem',
    'localization' => 'Localization',
    'http-client' => 'HTTP Client',
    'testing' => 'Testing',
    'http-tests' => 'HTTP Tests',
    'artisan' => 'Artisan Console',
    'scheduling' => 'Task Scheduling',
    'events' => 'Events',
    'queues' => 'Queues',
    'notifications' => 'Notifications',
    'cache' => 'Cache',
    'packages' => 'Package Development',
    'scout' => 'Laravel Scout',
    'deployment' => 'Deployment',
];

$sources = [];
foreach ($chapters as $page => $title) {
    $sources['laravel-12-'.$page] = [
        'title' => 'Laravel 12: '.$title,
        'publisher' => 'Laravel',
        'url' => 'https://laravel.com/docs/12.x/'.$page,
        'version' => 'Laravel 12.x',
        'section' => $title,
        'keywords' => [],
    ];
}

return $sources;
