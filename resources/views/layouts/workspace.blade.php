@extends('layouts.app')
@section('content')
<a class="visually-hidden-focusable skip" href="#workspace">Skip to content</a>
<aside class="offcanvas-lg offcanvas-start rail" tabindex="-1" id="navigation" aria-label="Workspace menu">
    <div class="d-flex align-items-center justify-content-between px-3 mast">
        <span class="brand"><i class="bi bi-terminal-fill" aria-hidden="true"></i> Backend Lab</span>
        <button class="btn-close d-lg-none" type="button" data-bs-dismiss="offcanvas" data-bs-target="#navigation" aria-label="Close menu"></button>
    </div>
    <nav aria-label="Primary" class="d-grid gap-1 p-2">
        @foreach ([
            ['/', 'grid', 'Dashboard'],
            ['/tracks', 'layers', 'Learning Tracks'],
            ['/notes', 'journal-text', 'My Notes'],
            ['/tasks', 'kanban', 'My Tasks'],
            ['/books', 'book', 'Books'],
        ] as [$path, $icon, $label])
            <a href="{{ $path }}" @if(request()->is(trim($path, '/') ?: '/') || ($path !== '/' && request()->is(trim($path, '/').'/*'))) aria-current="page" @endif>
                <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>{{ $label }}
            </a>
        @endforeach
    </nav>
</aside>
<div class="surface">
    <header class="bar">
        <button type="button" class="btn d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#navigation" aria-controls="navigation" aria-label="Open menu"><i class="bi bi-list"></i></button>
        <nav aria-label="Breadcrumb" class="text-truncate">
            <span class="d-none d-sm-inline">Workspace <i class="bi bi-chevron-right mx-2 small"></i></span>
            @yield('trail')<span aria-current="page">@yield('title')</span>
        </nav>
        <a class="ms-auto btn btn-sm" href="{{ route('profile') }}" aria-label="Profile"><i class="bi bi-person"></i></a>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm text-nowrap" aria-label="Sign out"><i class="bi bi-box-arrow-right me-1"></i> Sign out</button>
        </form>
    </header>
    <div id="workspace" class="workspace" tabindex="-1">
        <h1 class="mb-3">@yield('title')</h1>
        @yield('page')
    </div>
</div>
@endsection
