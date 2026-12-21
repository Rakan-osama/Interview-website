@extends('layouts.workspace')
@section('title', 'Interview practice')
@section('page')
<div class="insights">
<x-card class="reader">
    @if(session('status')) <p role="status">{{ session('status') }}</p> @endif
    <h2>Configure a round</h2>
    <p class="muted">Choice questions are graded automatically. Compare written answers with the reference and choose what to review.</p>
    @foreach($errors->all() as $error)<x-alert type="danger">{{ $error }}</x-alert>@endforeach
    <form method="post" action="{{ route('interview') }}">
        @csrf
        @foreach([
            'mode' => ['Practice mode', ['mixed'=>'Mixed','topic'=>'Topic','timed'=>'Timed · 10 minutes','role'=>'Role-based','mistakes'=>'Mistakes','saved'=>'Bookmarked questions'] + ($topics->isEmpty() ? [] : ['fintech'=>'Fintech practice'])],
            'module'=>['Fintech module', [''=>'All modules'] + $topics->pluck('module','position')->all()],
            'topic'=>['Lesson', [''=>'All lessons'] + $topics->pluck('title','id')->all()],
            'format'=>['Format', [''=>'All formats'] + collect(\App\Enums\QuestionType::cases())->mapWithKeys(fn ($type)=>[$type->value=>$type->label()])->all()],
            'status'=>['Practice status', [''=>'Any status','answered'=>'Answered','unanswered'=>'Unanswered','missed'=>'Incorrect choices','saved'=>'Bookmarked']],
            'track' => ['Track for topic practice', $tracks->pluck('title','id')],
            'role' => ['Role for role-based practice', ['laravel'=>'Laravel developer','database'=>'Database engineer','platform'=>'Platform engineer']],
            'level' => ['Difficulty', [''=>'All levels','Junior'=>'Junior','Mid-Level'=>'Mid-Level','Senior'=>'Senior']],
        ] as $field => [$label, $choices])
            <div data-round-field="{{ $field }}">
            <label for="{{ $field }}">{{ $label }}</label>
            <select class="form-select mb-3" name="{{ $field }}" id="{{ $field }}">
                @foreach($choices as $key=>$text)<option value="{{ $key }}" @selected((string) old($field, $field==='mode' && request()->boolean('fintech') ? 'fintech' : '') === (string) $key)>{{ $text }}</option>@endforeach
            </select>
            </div>
        @endforeach
        <x-button>Start round</x-button>
    </form>
</x-card>
<x-card>
    <h2><i class="bi bi-clock-history me-2"></i>Round history</h2>
    @forelse($history as $round)
        <details class="py-2 border-bottom" @if($loop->first) open @endif>
            <summary>{{ $round->latest }} UTC · {{ $round->answered }} answered {{ session('round.id') === $round->round_id ? '· Active' : '' }}</summary>
            <x-round-results :results="collect((array)$round)" />
        </details>
    @empty
        <p class="muted">Graded answers and self-assessments will appear here as you practice.</p>
    @endforelse
    {{ $history->links() }}
    @if($weak->isNotEmpty())
        <h3 class="mt-4">Review suggestions</h3>
        <p class="muted">Tracks with the most missed answers or requests for review across your rounds.</p>
        @foreach($weak as $topic)
            <a class="d-block mb-2" href="{{ route('tracks.show',$topic->slug) }}">{{ $topic->title }} · {{ $topic->flags }}</a>
        @endforeach
    @endif
</x-card>
</div>
@endsection
