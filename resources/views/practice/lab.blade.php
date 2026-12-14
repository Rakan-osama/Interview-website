@extends('layouts.workspace')
@section('title', 'Practice labs')
@section('page')
@if(isset($status))
    <p role="status">{{ $status }}</p>
    @if($rows)
        <div class="table-responsive">
            <table class="table">
                <thead><tr>@foreach(array_keys($rows[0]) as $field)<th>{{ $field }}</th>@endforeach</tr></thead>
                <tbody>
                @foreach($rows as $row)
                    <tr>@foreach($row as $value)<td>{{ $value ?? 'NULL' }}</td>@endforeach</tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endif
<x-card class="mb-3">
    <h2>MariaDB sales exercise</h2>
    <p>Return cents for each sale in ascending ID order. Keep duplicate amounts and missing values.</p>
    <p><code>lab_sales</code> has an integer primary key <code>id</code>, indexed <code>store_id</code> and nullable <code>cents</code>.</p>
    <details class="mb-3">
        <summary>Fixture and supported syntax</summary>
        <p>Rows (id, store_id, cents) are (1, 1, 250), (2, 1, 250), (3, 2, NULL), (4, 2, 100).</p>
        <p>Select columns or COUNT, SUM, MIN and MAX. Use one numeric comparison (=, &lt;, &gt;) or IS [NOT] NULL, one GROUP BY column and one ORDER BY column. Omit the semicolon.</p>
    </details>
    <form method="post">
        @csrf
        <x-code-editor language="sql" label="SQL query" name="query" :editable="true" :code="$query ?? 'SELECT id, cents FROM lab_sales ORDER BY id'" />
        <div class="d-flex gap-2 flex-wrap mt-3">
            @foreach(['select'=>'Run query','explain'=>'Explain','analyze'=>'Analyze','transaction'=>'Try update and rollback','reset'=>'Reset fixture'] as $action=>$label)
                <button class="btn btn-outline-primary" name="action" value="{{ $action }}">{{ $label }}</button>
            @endforeach
        </div>
    </form>
</x-card>
<h2>PHP CLI exercises</h2>
<p>Predict the output and run the reviewed program. Editor changes are for local experimentation. The server runs the original fixture.</p>
@foreach($programs as $index=>$program)
    <x-card class="mb-3">
        <h3 class="h6">{{ $program['title'] }}</h3>
        <p>{{ $program['objective'] }}</p>
        <x-code-editor language="php" :label="$program['title']" :code="$program['code']" />
        <form method="post" class="mt-3">
            @csrf
            <input type="hidden" name="program" value="{{ $index }}">
            <button class="btn btn-primary" name="action" value="php">Run original fixture</button>
        </form>
    </x-card>
@endforeach
@endsection
