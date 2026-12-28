@extends('layouts.app')
@section('content')
<a class="visually-hidden-focusable skip" href="#workspace">Skip to content</a>
<aside class="offcanvas-lg offcanvas-start rail" tabindex="-1" id="navigation" aria-label="Workspace menu">
    <div class="d-flex align-items-center justify-content-between px-3 mast">
        <a class="home-mark" href="/" aria-label="Backend Lab home"><x-brand /></a>
        <button class="btn-close d-lg-none" type="button" data-bs-dismiss="offcanvas" data-bs-target="#navigation" aria-label="Close menu"></button>
    </div>
    <nav aria-label="Primary" class="rail-links">
        @foreach ([
            ['/', 'grid', 'Dashboard'],
            ['/tracks', 'layers', 'Learning Tracks'],
            ['/notes', 'journal-text', 'My Notes'],
            ['/tasks', 'kanban', 'My Tasks'],
            ['/books', 'book', 'Books'],
        ] as [$path, $icon, $label])
            @if ($section = (['/' => 'Overview', '/tracks' => 'Learn', '/notes' => 'Personal'][$path] ?? null))
                <div class="rail-label">{{ $section }}</div>
            @endif
            <a href="{{ $path }}" title="{{ $label }}" aria-label="{{ $label }}"
                @if(request()->is(trim($path, '/') ?: '/') || ($path !== '/' && request()->is(trim($path, '/').'/*') && !request()->routeIs('labs*', 'interview*'))) aria-current="page" @endif>
                <i class="bi bi-{{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>
    <nav aria-label="Practice" class="rail-links">
        <div class="rail-label">Practice</div>
        @foreach ([['interview','chat-square-text','Interview Practice'],['labs','terminal','Labs']] as [$route,$icon,$label])
            <a href="{{ route($route) }}" title="{{ $label }}" aria-label="{{ $label }}" @if(request()->routeIs($route.'*')) aria-current="page" @endif>
                <i class="bi bi-{{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>
</aside>
<div class="surface" @if(request()->routeIs('tracks')) data-track-library @endif>
    <header class="bar">
        <img class="d-lg-none ms-1" src="/assets/backend-lab-brand/backend-lab-icon.svg" alt="Backend Lab" width="30" height="30">
        <button type="button" class="btn d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#navigation" aria-controls="navigation" aria-label="Open menu"><i class="bi bi-list"></i></button>
        <button class="btn d-none d-lg-inline-flex me-2" type="button" data-collapse-rail aria-label="Toggle sidebar" aria-expanded="true" aria-controls="navigation"><i class="bi bi-layout-sidebar-inset"></i></button>
        @if(request()->routeIs('tracks'))
            <div class="tc-brand"><strong>Backend Lab</strong><span>Laravel Learning App</span></div>
        @elseif(View::hasSection('notes-navigation'))
            @yield('notes-navigation')
        @else
        <x-breadcrumbs>@yield('trail')<span aria-current="page">@yield('title')</span></x-breadcrumbs>
        @endif
        <button type="button" class="btn ms-auto search-button" data-open-search aria-label="Search workspace" aria-keyshortcuts="Control+k Meta+k">
            <i class="bi bi-search"></i><span class="d-none d-xl-inline"> Search <kbd>Ctrl K</kbd></span>
        </button>
        <button type="button" class="btn" data-theme-toggle aria-label="Dark theme" title="Toggle dark theme"><i class="bi bi-moon-stars"></i></button>
        <a class="btn btn-sm profile-link" title="Profile" href="{{ route('profile') }}" aria-label="Profile"><i class="bi bi-person-circle"></i></a>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm text-nowrap" aria-label="Sign out"><i class="bi bi-box-arrow-right me-1"></i><span class="d-none d-sm-inline"> Sign out</span></button>
        </form>
        @yield('notes-create')
    </header>
    <dialog id="global-search" aria-labelledby="search-heading">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 id="search-heading" class="mb-0">Search workspace</h2>
            <button class="btn-close" type="button" aria-label="Close search"></button>
        </div>
        <label for="global-query" class="visually-hidden">Search by title or question</label>
        <input id="global-query" type="search" class="form-control" maxlength="100" autocomplete="off" placeholder="Tracks, lessons, questions, books, notes or tasks" autofocus>
        <p class="muted mt-3" role="status">Enter at least two characters.</p>
        <div data-results></div>
    </dialog>
    <div id="workspace" class="workspace" tabindex="-1">
        @unless(request()->routeIs('lessons.show', 'tracks'))<h1 class="mb-3">@yield('title')</h1>@endunless
        @yield('page')
    </div>
</div>
@endsection
