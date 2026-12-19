@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
<div class="auth">
    <form method="post" action="{{ route('login') }}" class="panel">
        @csrf
        <div class="brand mb-4"><i class="bi bi-terminal-fill" aria-hidden="true"></i> Backend Lab</div>
        <h1 class="mb-4">Sign in</h1>
        @include('account-feedback')
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
        <label class="form-label" for="password">Password</label>
        <input class="form-control mb-4" type="password" id="password" name="password" autocomplete="current-password" required>
        <label class="mb-3"><input class="form-check-input me-1" type="checkbox" name="remember" value="1" @checked(old('remember'))> Remember me</label>
        <button class="btn btn-primary w-100">Sign in</button>
        <div class="d-flex flex-wrap justify-content-between mt-3">
            <a href="{{ route('register') }}">Create account</a>
            <a href="{{ route('password.request') }}">Forgot password?</a>
        </div>
    </form>
</div>
@endsection
