<section id="analytics" class="mb-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <h2 class="mb-0">Learning insights</h2>
        <nav aria-label="Analytics date range" class="d-flex gap-1">
            @foreach([14,28,70] as $period)
                <a href="{{ request()->fullUrlWithQuery(['days'=>$period]) }}#analytics" class="btn btn-sm {{ $period === $range ? 'btn-primary' : 'btn-outline-secondary' }}" @if($period === $range) aria-current="true" @endif>{{ $period }} days</a>
            @endforeach
        </nav>
    </div>
    <div class="stats-grid mb-3">
        <x-stat label="Completed tracks" :value="$finished->count()" tone="award" icon="award" href="/tracks?completion=finished" />
        <x-stat :label="'Quiz accuracy · '.$range.'d'" :value="$accuracy === null ? '—' : $accuracy.'%'" tone="success" icon="check2-square" href="#accuracy" />
        <x-stat label="Current streak" :value="$streak.' '.Str::plural('day',$streak)" tone="progress" icon="fire" href="#activity" />
        <x-stat :label="'Interview questions · '.$range.'d'" :value="$covered" tone="info" icon="chat-square-text" href="#readiness" />
    </div>
    <div class="insights">
        <x-card id="activity">
            <h3>Learning activity</h3>
            <div class="heatmap" aria-hidden="true">
                @foreach($days as $date => $counts)
                    <span class="heat-{{ min(4,array_sum($counts)) }}" title="{{ $date }} · Lessons {{ $counts['lessons'] }} · Attempts {{ $counts['quizzes'] }}"></span>
                @endforeach
            </div>
            <label class="d-block small">Explore activity · {{ $zone }}
                <input type="range" class="form-range" data-day-slider min="0" max="{{ $range-1 }}" value="{{ $range-1 }}">
            </label>
            <output class="small d-block" data-day-output></output>
            <p class="muted">Gray to indigo · 0 to 4+ completions and graded attempts per day</p>
            <strong>Longest streak · {{ $longest }} {{ Str::plural('day',$longest) }}</strong>
            <details class="mt-2"><summary>Daily totals</summary>
                <table class="table"><thead><tr><th>Date</th><th>Lessons</th><th>Attempts</th></tr></thead><tbody>
                    @foreach(array_reverse($days) as $date=>$counts)
                        <tr><th>{{ $date }}</th><td>{{ $counts['lessons'] }}</td><td>{{ $counts['quizzes'] }}</td></tr>
                    @endforeach
                </tbody></table>
            </details>
        </x-card>
        <x-card>
            <h3>Weekly progress</h3>
            @php($week = array_slice($days,-7,null,true))
            @if(array_sum(array_column($week,'lessons')))
            <div class="week">
                @foreach($week as $date=>$counts)
                    <div title="{{ $date }} · {{ $counts['lessons'] }} completed">
                        {{ $counts['lessons'] }}
                        <span style="height:{{ 70*$counts['lessons']/max(1,max(array_column($week,'lessons'))) }}%"></span>
                        {{ date('D',strtotime($date)) }}
                    </div>
                @endforeach
            </div>
            <p class="muted">Completed lessons · last seven days</p>
            @else
                <p class="muted">Complete a lesson to see this week's daily totals.</p>
            @endif
            <x-completion-chart :days="$days" />
        </x-card>
        <x-card>
            <h3>Skills by track</h3>
            @if($scores->isEmpty())
                <x-empty title="No graded topics" icon="diagram-3">Answer a graded question to see your strongest topics and areas to review.</x-empty>
            @else
                <x-radar :scores="$scores" />
                @foreach($scores->count() > 1 ? ['Strongest'=>$scores->first(),'Lowest score'=>$scores->last()] : ['Assessed'=>$scores->first()] as $label=>$topic)
                    <p class="mb-1">{{ $label }} · <a href="{{ route('tracks.show',$topic->slug) }}">{{ $topic->title }}</a> · {{ round($topic->score,1) }}%</p>
                @endforeach
            @endif
        </x-card>
        <x-card id="accuracy">
            <h3>Quiz performance</h3>
            @if($attempts)
                <div class="accuracy-ring" style="--rate:{{ $accuracy }}%"><strong>{{ $accuracy }}%</strong></div>
                <p class="text-center">{{ $scores->sum('correct') }} correct · {{ $attempts - $scores->sum('correct') }} incorrect</p>
                <p class="muted">Automatically graded choices only · {{ $range }} days</p>
            @else
                <x-empty title="No graded attempts in this period" icon="check2-square"><a href="/tracks">Find a lesson</a></x-empty>
            @endif
        </x-card>
    </div>
    <x-card class="mt-3" id="readiness">
        <h3>Interview readiness · {{ $range }} days</h3>
        <x-round-results :results="$interview" />
        <a href="/tracks/interview">Interview practice <i class="bi bi-arrow-right"></i></a>
    </x-card>
</section>
