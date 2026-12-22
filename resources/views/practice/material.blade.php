@if (!$presentation['generic'] && filled($context = data_get($variant->details, 'context')) && is_string($context))
    <p class="preserve">{{ $context }}</p>
@endif
@if (filled($artifact['content'] ?? null))
    <section class="mb-3">
        <h2 class="h6">Exercise material</h2>
        @if (!empty($inline) && $kind==='Coding' && $card['editMaterial'])
            <p class="small muted">Edit the starter code below.</p>
        @elseif (\App\Support\CodeLanguage::mode($artifact['language'] ?? null, $artifact['content']))
            <x-code-block :language="$artifact['language'] ?? null" label="Exercise material" :code="$artifact['content']" />
        @else
            <p class="preserve">{{ $artifact['content'] }}</p>
        @endif
        @php($sections = ['requirements' => 'Requirements'])
        @if (!$variant->question->type->isChoice() || $attempt)
            @php($sections += ['checks' => 'Checks', 'expected' => 'Expected result'])
        @endif
        @foreach ($sections as $key => $heading)
            @if (filled($artifact[$key] ?? null))
                <h3 class="h6 mt-3">{{ $heading }}</h3>
                @if ($key === 'checks' && ($artifact['kind'] ?? null) === 'php-practice')
                    <x-code-block language="php" :label="$heading" filename="Checks.php" :code="$artifact[$key]" />
                @else
                    <p class="preserve">{{ $artifact[$key] }}</p>
                @endif
            @endif
        @endforeach
    </section>
@endif
