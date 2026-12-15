<div id="review" class="row row-cols-1 row-cols-xl-3 g-3 mb-3">
    <div class="col">
        <x-card class="h-100">
            <h2>Unstudied areas</h2>
            @if ($overall['unstudied'] > 0)
                <p>{{ $overall['unstudied'] }} {{ Str::plural('lesson', $overall['unstudied']) }} still to open or complete.</p>
                <ul class="mb-0">
                    @foreach ($coverage['domains']->where('unstudied', '>', 0) as $domain)
                        <li>{{ $domain['title'] }} <span class="text-body-secondary">{{ $domain['unstudied'] }}</span></li>
                    @endforeach
                </ul>
            @elseif ($overall['total'] > 0)
                <p class="mb-0">You have visited or completed every active lesson.</p>
            @else
                <p class="mb-0">No active lessons are available.</p>
            @endif
        </x-card>
    </div>
    <div class="col">
        <x-card class="h-100">
            <h2>MCQ review</h2>
            @if ($misses->isEmpty())
                <p class="mb-0">No missed choices to review here.</p>
            @else
                <ul class="list-unstyled mb-0">
                    @foreach ($misses as $miss)
                        <li class="border-top py-2">
                            <a href="{{ route('practice.show', [$miss->track_slug, $miss->lesson_slug, $miss->question_variant_id]) }}">{{ $miss->title }}</a>
                            <div class="small text-body-secondary">{{ $miss->lesson_title }} · {{ $miss->misses > 1 ? $miss->misses.' misses' : 'Latest attempt incorrect' }}</div>
                        </li>
                    @endforeach
                </ul>
            @endif
            {{ $misses->links() }}
        </x-card>
    </div>
    <div class="col">
        <x-card class="h-100">
            <h2>Bookmarked lessons</h2>
            @if ($bookmarks->isEmpty())
                <p class="mb-0">No review bookmarks here.</p>
            @else
                <ul class="mb-0">
                    @foreach ($bookmarks as $bookmark)
                        <li><a href="{{ route('lessons.show', [$bookmark->track_slug, $bookmark->slug]) }}">{{ $bookmark->title }}</a></li>
                    @endforeach
                </ul>
            @endif
            {{ $bookmarks->links() }}
        </x-card>
    </div>
</div>
