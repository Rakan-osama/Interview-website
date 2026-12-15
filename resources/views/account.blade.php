@extends('layouts.app')
@php
    $heading = ['register'=>'Create account', 'forgot'=>'Request a reset link', 'reset'=>'Reset password'][$mode];
    $action = ['register'=>'register', 'forgot'=>'password.email', 'reset'=>'password.update'][$mode];
@endphp
@section('title', $heading)
@section('content')
<div class="auth">
    <form method="post" action="{{ route($action) }}" class="panel">
        @csrf
        <div class="brand mb-4"><i class="bi bi-terminal-fill" aria-hidden="true"></i> Backend Lab</div>
        <h1 class="mb-3">{{ $heading }}</h1>
        @include('account-feedback')
        @if($mode === 'forgot')<p class="muted">Enter your account email to request a password reset link.</p>@endif
        @if($mode === 'reset')
            <input type="hidden" name="token" value="{{ request()->route('token') }}">
        @endif
        @if($mode === 'register')
            <label class="form-label" for="name">Name</label>
            <input class="form-control mb-3" name="name" id="name" value="{{ old('name') }}" autocomplete="name" required>
        @endif
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" type="email" name="email" id="email" value="{{ old('email', is_string(request('email')) ? request('email') : '') }}" autocomplete="email" required>
        @if($mode !== 'forgot')
            @include('new-password')
        @endif
        <button class="btn btn-primary w-100 mb-3">{{ $heading }}</button>
        <a href="{{ route('login') }}">Sign in</a>
    </form>
</div>
@endsection
