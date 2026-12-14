@extends('layouts.workspace')
@section('title', 'Interview practice')
@section('page')
<x-card class="reader">
    @if(session('status')) <p role="status">{{ session('status') }}</p> @endif
    <form method="post" action="{{ route('interview') }}">
        @csrf
        @foreach([
            'mode' => ['Practice mode', ['mixed'=>'Mixed','topic'=>'Topic','timed'=>'Timed · 10 minutes','role'=>'Role-based','mistakes'=>'Mistakes']],
            'track' => ['Track for topic practice', $tracks->pluck('title','id')],
            'role' => ['Role for role-based practice', ['laravel'=>'Laravel developer','database'=>'Database engineer','platform'=>'Platform engineer']],
            'level' => ['Difficulty', [''=>'All levels','Junior'=>'Junior','Mid-Level'=>'Mid-Level','Senior'=>'Senior']],
        ] as $field => [$label, $choices])
            <label for="{{ $field }}">{{ $label }}</label>
            <select class="form-select mb-3" name="{{ $field }}" id="{{ $field }}">
                @foreach($choices as $key=>$text)<option value="{{ $key }}">{{ $text }}</option>@endforeach
            </select>
        @endforeach
        <x-button>Start round</x-button>
    </form>
</x-card>
@endsection
