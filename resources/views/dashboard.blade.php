@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $h = now()->hour;
        $hello = $h < 12 ? 'Good morning' : ($h < 17 ? 'Good afternoon' : 'Good evening');
    @endphp

    <div class="hero">
        <div>
            <p class="eyebrow">{{ now()->format('l, j F Y') }}</p>
            <h2>{{ $hello }}, {{ auth()->user()->name }}</h2>
            <p class="lead">{{ $present }} of {{ $activeKids }} children are at the centre right now.</p>
        </div>
    </div>

    {{-- Red banner: unresolved high-risk alerts (Management only) --}}
    @if ($isMgmt && $urgent->isNotEmpty())
        <a class="urgent-banner" href="{{ route('alerts.show', $urgent->first()) }}">
            ⚠ {{ $urgent->count() }} high-risk alert{{ $urgent->count() > 1 ? 's' : '' }}
            {{ $urgent->count() > 1 ? 'need' : 'needs' }} review. Click to open.
        </a>
    @endif

    {{-- Number cards --}}
    <div class="stats">
        <div class="card stat">
            <small>Children present</small>
            <div class="num">{{ $present }}</div>
            <small>of {{ $activeKids }} active</small>
        </div>

        <div class="card stat" style="--c:var(--sage)">
            <small>Staff on duty</small>
            <div class="num">{{ $staffOn }}</div>
            <small>
                @if ($staffOn)
                    1 : {{ number_format($present / $staffOn, 1) }} staff to child
                @else
                    no staff on duty
                @endif
            </small>
        </div>

        @if ($isMgmt)
            <div class="card stat {{ $urgent->isNotEmpty() ? 'urgent' : '' }}" style="--c:var(--peach)">
                <small>New alerts</small>
                <div class="num">{{ $newAlerts }}</div>
                <small>waiting for review</small>
            </div>
            <div class="card stat">
                <small>Under review</small>
                <div class="num">{{ $inReview }}</div>
                <small>follow-up in progress</small>
            </div>
        @else
            <div class="card stat" style="--c:var(--peach)">
                <small>Concerns today</small>
                <div class="num">{{ $concerns->count() }}</div>
                <small>reported by staff</small>
            </div>
            <div class="card stat">
                <small>Activities logged</small>
                <div class="num">{{ $activitiesToday }}</div>
                <small>so far today</small>
            </div>
        @endif
    </div>

    {{-- Smart suggestions --}}
    <div class="suggest">
        <h3>Smart suggestions <span class="ai-tag">RULE-BASED</span></h3>
        <ul>
            @forelse ($suggestions as $s)
                <li class="{{ $s['lvl'] }}">{{ $s['txt'] }}</li>
            @empty
                <li>No suggestions right now. Everything looks on track.</li>
            @endforelse
        </ul>
        <p class="note">Suggestions are prompts for staff. People decide what to do.</p>
    </div>

    <div class="grid2">
        {{-- Room occupancy --}}
        <div class="card">
            <h3>Room occupancy</h3>

            @php
                $warn = false;
            @endphp

            @foreach ($rooms as $key => $room)
                @php
                    $n = $presentByRoom->get($key, 0);
                    $d = $dutyByRoom->get($key, 0);
                    $noStaff = $n > 0 && $d === 0;
                    if ($noStaff) {
                        $warn = true;
                    }
                @endphp

                <p style="margin-top:14px"><b>{{ $room['name'] }}</b> – {{ $n }}/{{ $room['cap'] }} children, {{ $d }} staff</p>
                <div class="bar">
                    <span class="{{ $noStaff ? 'hot' : '' }}" style="width:{{ min(100, $n / $room['cap'] * 100) }}%"></span>
                </div>
            @endforeach

            @if ($warn)
                <p class="tag high" style="margin-top:6px">A room has children but no staff on duty</p>
            @endif
        </div>

        {{-- Latest alerts (Management) or latest concerns (Staff) --}}
        <div class="card">
            <h3>{{ $isMgmt ? 'Latest alerts' : 'Latest concerns' }}</h3>
            <div style="margin-top:12px">
                @if ($isMgmt)
                    @forelse ($latestAlerts as $a)
                        <a class="alert-row {{ $a->is_urgent ? 'urgent' : '' }}" href="{{ route('alerts.show', $a) }}">
                            <span class="dot {{ $a->risk }}"></span>
                            <div class="info">
                                <b>{{ $a->child->name }}</b><br>
                                <small>{{ $a->source }}</small>
                            </div>
                            <span class="tag {{ $a->status_class }}">{{ $a->status }}</span>
                        </a>
                    @empty
                        <p class="empty">No alerts.</p>
                    @endforelse
                @else
                    @forelse ($concerns->take(3) as $x)
                        <div class="log">
                            <b>{{ $x->child->name }}</b> · {{ $x->reported_at->format('H:i') }}<br>
                            {{ $x->description }}
                        </div>
                    @empty
                        <p class="empty">No concerns reported today.</p>
                    @endforelse
                @endif
            </div>
        </div>
    </div>
@endsection