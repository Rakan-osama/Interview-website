@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="container py-4">
    <h1>Dashboard</h1>
    <p>Signed in as {{ auth()->user()->name }}</p>
    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-secondary">Sign out</button>
    </form>
</div>
@endsection
