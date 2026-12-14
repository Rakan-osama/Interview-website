<x-card class="mb-3">
    <h2>Skill coverage</h2>
    @foreach ($coverage['domains'] as $domain)
        <details class="border-top py-2">
            <summary>{{ $domain['title'] }} <span class="text-body-secondary">{{ $domain['completed'] }} / {{ $domain['total'] }}</span></summary>
            <ul class="mt-2 mb-0">
                @foreach ($domain['tracks'] as $track)
                    <li>
                        <a href="{{ route('tracks.show', $track['slug']) }}">{{ $track['title'] }}</a>
                        <span class="text-body-secondary">{{ $track['completed'] }} / {{ $track['total'] }} · {{ $track['status'] }}</span>
                    </li>
                @endforeach
            </ul>
        </details>
    @endforeach
</x-card>
