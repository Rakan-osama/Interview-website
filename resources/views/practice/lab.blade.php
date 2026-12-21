@extends('layouts.workspace')
@section('title', 'Practice labs')
@section('page')
@php($php = isset($selected) && isset($programs[$selected]))
<x-tabs label="Exercise language">
    <a href="{{ route('labs') }}" @if(!$php) aria-current="page" @endif>MariaDB</a>
    <a href="{{ route('labs',['program'=>3]) }}" @if($php) aria-current="page" @endif>PHP CLI exercises</a>
</x-tabs>
@foreach($errors->all() as $error)<x-alert type="danger">{{ $error }}</x-alert>@endforeach
<div class="d-lg-none">
    <x-tabs label="Exercise panels">
        <a href="#problem">Problem</a><a href="#editor">Code</a><a href="#results">Results</a>
    </x-tabs>
</div>
<div class="lab-grid">
    <x-card id="problem">
        @if($php)
            @php($program = $programs[$selected])
            <form method="get" class="mb-3">
                <label for="program">PHP exercise</label>
                <div class="d-flex gap-2">
                    <select id="program" name="program" class="form-select">
                        @foreach($programs as $i=>$entry)
                            <option value="{{ $i }}" @selected($i == $selected)>{{ $entry['title'] }}</option>
                        @endforeach
                    </select>
                    <x-button>Open</x-button>
                </div>
            </form>
            <h2>{{ $program['title'] }}</h2>
            <p>{{ $program['objective'] }}</p>
            @if(isset($program['cases']))
                <p>Given an integer list and target, return two distinct zero-based indices. Use the first matching right index and earliest valid left index. Return null if no pair exists.</p>
                <table class="table">
                    <thead><tr><th>Values, target</th><th>Result</th></tr></thead>
                    <tbody>
                        @foreach($program['cases'] as [$input,$result])
                            <tr><td><code>{{ $input }}</code></td><td>{{ $result }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
                <h3>Complexity</h3>
                <p>Testing every pair takes O(n²) time. Checking a hash map before storing each value takes expected O(n) time and O(n) space. Keeping the first index handles duplicates without reusing an element.</p>
            @else
                <p>{{ $program['explanation'] }}</p>
                <h3>Expected output</h3><div class="output-panel preserve">{{ $program['expected'] }}</div>
            @endif
            <p class="muted mt-3">Only the approved program runs. Scratch edits stay in this tab.</p>
        @else
            <h2>MariaDB sales exercise</h2>
            <p>Return cents for each sale in ascending ID order. Keep duplicate amounts and missing values.</p>
            <details open>
                <summary>Schema · lab_sales</summary>
                <p class="muted">Integer primary key id, indexed store_id and nullable cents.</p>
                <table class="table">
                    <thead><tr><th>id</th><th>store_id</th><th>cents</th></tr></thead>
                    <tbody>
                        @foreach(require database_path('content/lab-sales.php') as $sale)
                            <tr><td>{{ $sale['id'] }}</td><td>{{ $sale['store_id'] }}</td><td>{{ $sale['cents'] ?? 'NULL' }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </details>
            <p>Choose named columns or COUNT, SUM, MIN and MAX. Use one numeric comparison (=, &lt;, &gt;) or IS [NOT] NULL, one GROUP BY column and one ORDER BY column. Omit the semicolon.</p>
            <p class="muted">Read-only · 200 rows · 1 second · 128 KiB</p>
            <p>EXPLAIN estimates the plan. MariaDB ANALYZE executes the allowed query and reports actual work. MySQL uses different syntax.</p>
        @endif
    </x-card>
    <div>
        <x-card id="editor" class="mb-3">
            @if($php)
                <x-code-block language="php" :scratch="true" :label="$program['title']" :code="$program['code']" />
                <form method="post" action="{{ route('labs') }}#results" class="mt-3">
                    @csrf
                    <input type="hidden" name="program" value="{{ $selected }}">
                    <x-button name="action" value="php">Run original fixture</x-button>
                </form>
            @else
                <form method="post" action="{{ route('labs') }}#results">
                    @csrf
                    <h2><i class="bi bi-database me-2"></i>SQL editor</h2>
                    <x-code-editor language="sql" label="SQL query" name="query" :editable="true" :code="old('query', $query ?? 'SELECT id, cents FROM lab_sales ORDER BY id')" />
                    <div class="d-flex gap-2 flex-wrap mt-3">
                        <x-button name="action" value="select">Run query</x-button>
                        @foreach(['explain'=>'Explain','analyze'=>'Analyze','transaction'=>'Try update and rollback','reset'=>'Reset fixture'] as $value=>$label)
                            <button class="btn btn-outline-primary" name="action" value="{{ $value }}">{{ $label }}</button>
                        @endforeach
                    </div>
                </form>
            @endif
        </x-card>
        <x-card id="results" aria-live="polite">
            <h2>{{ in_array($action ?? '', ['explain','analyze']) ? 'Execution plan' : 'Results' }}</h2>
            @isset($status)
                <p class="alert {{ $rows && $status !== 'Fixture failed.' && !str_starts_with($status,'Check') ? 'alert-success' : 'alert-warning' }}" role="status">{{ $status }}</p>
                @if($rows)
                    <div class="table-responsive" tabindex="0">
                        <table class="table">
                            <thead><tr>@foreach(array_keys($rows[0]) as $field)<th>{{ $field }}</th>@endforeach @if($php)<th>Test</th>@endif</tr></thead>
                            <tbody>
                                @foreach($rows as $row)
                                    <tr>
                                        @foreach($row as $value)<td class="preserve">{{ $value ?? 'NULL' }}</td>@endforeach
                                        @if($php)<td>{{ $row['Expected'] === $row['Actual'] ? 'Passed' : 'Failed' }}</td>@endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @else
                <p class="muted mb-0">Run the exercise to see results.</p>
            @endisset
        </x-card>
    </div>
</div>
@endsection
