<section class="concept-panel" data-finance-lab>
    <h2 id="finance-lab">{{ $lab['title'] }}</h2>
    <p>{{ $lab['task'] }}</p>
    <x-code-block language="sql" label="Synthetic query" :code="$lab['query']" />
    <x-code-block language="php" label="Laravel · Illuminate Support Facades DB" :code="'$row = DB::selectOne($query, $bindings);'.PHP_EOL.'echo $row->result;'" />
    <label class="d-block mb-2">Test case and bound values
        <select class="form-select">
            @foreach($lab['samples'] as $i=>[$name,$values,$expected])
                <option value="{{ route('fintech.lab', [$lesson->position, $i]) }}">{{ $name }} · {{ json_encode($values) }}</option>
            @endforeach
        </select>
    </label>
    <button type="button" class="btn btn-primary" data-run-fixture>Run Laravel + MariaDB</button>
    <output class="output-panel d-block mt-2" aria-live="polite">Predict the result, then run the fixed query.</output>
    <p class="muted mt-2">{{ $lab['limit'] }}</p>
</section>
