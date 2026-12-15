@extends('layouts.workspace')
@section('title', 'Profile')
@section('page')
@include('account-feedback')
<div class="grid-cards">
    <x-card>
        <h2>Account details</h2>
        <p class="muted">Confirm your password to change your name or email.</p>
        <form method="post" action="/profile">
            @csrf
            @method('PATCH')
            <label for="name">Name</label>
            <input class="form-control mb-3" name="name" id="name" value="{{ old('name', auth()->user()->name) }}" required>
            <label for="email">Email</label>
            <input class="form-control mb-3" type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}" required>
            <label for="confirm">Current password</label>
            <input class="form-control mb-3" type="password" name="current_password" id="confirm" autocomplete="current-password" required>
            <x-button>Save profile</x-button>
        </form>
    </x-card>
    <x-card>
        <h2>Security</h2>
        <form method="post" action="/profile/password">
            @csrf
            @method('PUT')
            <label for="current">Current password</label>
            <input class="form-control mb-3" type="password" name="current_password" id="current" autocomplete="current-password" required>
            @include('new-password')
            <x-button>Change password</x-button>
        </form>
    </x-card>
</div>
@endsection
