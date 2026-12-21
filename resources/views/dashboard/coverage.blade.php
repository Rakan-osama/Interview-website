<x-card class="mb-3">
    <h2>Skill coverage</h2>
    @foreach ($coverage['domains'] as $domain)
        <details class="border-top py-2">
            <summary>{{ $domain['title'] }} <span class="text-body-secondary">{{ $domain['completed'] }} / {{ $domain['total'] }}</span></summary>
            <x-progress class="mt-2" :percent="$domain['percent']" :label="$domain['title']" />
            <ul class="mt-2 mb-0">
                @foreach ($domain['tracks'] as $track)
                    <li>
                        <a href="{{ route('tracks.show', $track['slug']) }}">{{ $track['title'] }}</a>
                        <span class="text-body-secondary">{{ $track['completed'] }} / {{ $track['total'] }} · {{ $track['status'] }}</span>
                        <x-progress class="my-2" :percent="$track['percent']" :label="$track['title']" />
                    </li>
                @endforeach
            </ul>
        </details>
        <x-progress class="domain-bar mb-2" :percent="$domain['percent']" :label="$domain['title']" />
    @endforeach
</x-card>
