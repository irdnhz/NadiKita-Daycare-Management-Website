@extends('layouts.app')

@section('title', 'Daily records')

@section('content')
    @php
        // keep the chosen date when switching tabs (Management only)
        $keep = $isMgmt && !$day->isToday() ? ['date' => $day->toDateString()] : [];
    @endphp

    <div class="top">
        <div>
            <h2>Daily records</h2>
            <p>
                @if ($isMgmt)
                    Entries recorded by daycare staff
                @else
                    Activities, staffing and concerns for {{ now()->format('j F Y') }}
                @endif
            </p>
        </div>

        @if ($isMgmt)
            <span class="viewonly">View only</span>
        @endif
    </div>

    <div class="tabs">
        <a href="{{ route('records.index', ['tab' => 'act'] + $keep) }}"
            class="{{ $tab === 'act' ? 'on' : '' }}">Activities</a>
        <a href="{{ route('records.index', ['tab' => 'stf']) }}" class="{{ $tab === 'stf' ? 'on' : '' }}">Staffing &amp;
            occupancy</a>
        <a href="{{ route('records.index', ['tab' => 'con'] + $keep) }}"
            class="{{ $tab === 'con' ? 'on' : '' }}">Concerns</a>
    </div>

    {{-- Date picker: Management only, on the tabs that list entries --}}
    @if ($isMgmt && $tab !== 'stf')
        <form class="datebar" method="GET" action="{{ route('records.index') }}">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <label for="date" style="margin:0">Date</label>
            <input id="date" type="date" name="date" value="{{ $day->toDateString() }}" max="{{ today()->toDateString() }}"
                onchange="this.form.submit()">
            @unless ($day->isToday())
                <a class="btn-s soft" href="{{ route('records.index', ['tab' => $tab]) }}">Back to today</a>
            @endunless
        </form>
    @endif

    {{-- ================= ACTIVITIES ================= --}}
    @if ($tab === 'act')
        @if ($isMgmt)
            <div class="card">
                <h3>Recorded activities · {{ $day->format('j F Y') }}</h3>
                <p class="note" style="margin:4px 0 14px">
                    {{ $activities->count() }} {{ $activities->count() === 1 ? 'entry' : 'entries' }}
                </p>
                <div class="wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Child</th>
                                <th>Activity</th>
                                <th>Meal</th>
                                <th>Nap</th>
                                <th>Recorded by</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($activities as $a)
                                <tr>
                                    <td>{{ $a->recorded_at->format('H:i') }}</td>
                                    <td><b>{{ $a->child->name }}</b></td>
                                    <td>{{ $a->activity }}</td>
                                    <td>{{ $a->meal ?: '–' }}</td>
                                    <td>{{ $a->nap ?: '–' }}</td>
                                    <td>{{ $a->caregiver?->name ?: '–' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty">No activities were recorded on this day.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="grid2">
                <form class="card" method="POST" action="{{ route('records.activity') }}">
                    @csrf
                    <h3>Add activity</h3>

                    <label>Child</label>
                    <select name="child_id">
                        @foreach ($children as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>

                    <label>Activity</label>
                    <input name="activity" placeholder="e.g. Story time" required>

                    <label>Meal</label>
                    <input name="meal" placeholder="e.g. Lunch – rice and vegetables">

                    <label>Nap period</label>
                    <input name="nap" placeholder="e.g. 13:00–14:00">

                    <label>Recorded by</label>
                    <select name="caregiver_id">
                        @foreach ($caregivers as $g)
                            <option value="{{ $g->id }}">{{ $g->name }}</option>
                        @endforeach
                    </select>

                    <button class="btn">Save activity</button>
                </form>

                <div class="card">
                    <h3>Today's activities</h3>
                    @forelse ($activities as $a)
                        <div class="log">
                            <b>{{ $a->child->name }}</b> – {{ $a->activity }}<br>
                            <small>
                                {{ $a->recorded_at->format('H:i') }} ·
                                {{ $a->meal ?: 'No meal noted' }} ·
                                Nap {{ $a->nap ?: '–' }} ·
                                {{ $a->caregiver?->name }}
                            </small>
                        </div>
                    @empty
                        <p class="empty">No activities yet. Add the first one.</p>
                    @endforelse
                </div>
            </div>
        @endif
    @endif

    {{-- ================= STAFFING & OCCUPANCY ================= --}}
    @if ($tab === 'stf')
        <div class="grid2">
            <div class="card">
                <h3>Staff on duty</h3>
                @if ($isMgmt)
                    <p class="note" style="margin:4px 0 12px">Staff update this list during the day.</p>
                @endif
                <div class="wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Staff</th>
                                <th>Room</th>
                                <th>On duty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($caregivers as $g)
                                <tr>
                                    <td><b>{{ $g->name }}</b></td>

                                    @if ($isMgmt)
                                        {{-- Management: read only --}}
                                        <td>{{ $rooms[$g->room]['name'] ?? $g->room }}</td>
                                        <td>
                                            <span class="tag {{ $g->on_duty ? 'active' : 'off' }}">
                                                {{ $g->on_duty ? 'On duty' : 'Off duty' }}
                                            </span>
                                        </td>
                                    @else
                                        {{-- Staff: can change --}}
                                        <td>
                                            <form method="POST" action="{{ route('caregivers.room', $g) }}">
                                                @csrf
                                                @method('PATCH')
                                                <select name="room" onchange="this.form.submit()">
                                                    @foreach ($rooms as $key => $room)
                                                        <option value="{{ $key }}" {{ $g->room === $key ? 'selected' : '' }}>
                                                            {{ $room['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('caregivers.duty', $g) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="tog {{ $g->on_duty ? 'on' : '' }}"
                                                    aria-label="Toggle duty for {{ $g->name }}"></button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <h3>Live occupancy</h3>
                @foreach ($rooms as $key => $room)
                    @php
                        $n = $presentByRoom->get($key, 0);
                        $d = $dutyByRoom->get($key, 0);
                    @endphp
                    <p style="margin-top:14px"><b>{{ $room['name'] }}</b> – {{ $n }}/{{ $room['cap'] }} children</p>
                    <div class="bar"><span style="width:{{ min(100, $n / $room['cap'] * 100) }}%"></span></div>
                    <p class="room-note">
                        {{ $d }} staff ·
                        @if ($d)
                            1 : {{ number_format($n / $d, 1) }}
                        @elseif ($n)
                            <span class="warn">no staff on duty</span>
                        @else
                            empty
                        @endif
                    </p>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ================= CONCERNS ================= --}}
    @if ($tab === 'con')
        @if ($isMgmt)
            <div class="card">
                <h3>Reported concerns · {{ $day->format('j F Y') }}</h3>
                <p class="note" style="margin:4px 0 14px">
                    {{ $concerns->count() }} {{ $concerns->count() === 1 ? 'concern' : 'concerns' }}
                </p>
                <div class="wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Child</th>
                                <th>What happened</th>
                                <th>Caregiver on duty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($concerns as $x)
                                <tr>
                                    <td>{{ $x->reported_at->format('H:i') }}</td>
                                    <td><b>{{ $x->child->name }}</b></td>
                                    <td>{{ $x->description }}</td>
                                    <td>{{ $x->caregiver?->name ?: '–' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty">No concerns were reported on this day.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="grid2">
                <form class="card" method="POST" action="{{ route('records.concern') }}">
                    @csrf
                    <h3>Report a concern</h3>

                    <label>Child</label>
                    <select name="child_id">
                        @foreach ($children as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>

                    <label>Caregiver on duty</label>
                    <select name="caregiver_id">
                        @foreach ($caregivers as $g)
                            <option value="{{ $g->id }}">{{ $g->name }}</option>
                        @endforeach
                    </select>

                    <label>What happened?</label>
                    <textarea name="description" rows="4" required placeholder="Describe what you saw. Stick to facts."></textarea>

                    <button class="btn">Submit concern</button>
                </form>

                <div class="card">
                    <h3>Concerns today</h3>
                    @forelse ($concerns as $x)
                        <div class="log">
                            <b>{{ $x->child->name }}</b> · {{ $x->reported_at->format('H:i') }}<br>
                            {{ $x->description }}<br>
                            <small>Caregiver: {{ $x->caregiver?->name }}</small>
                        </div>
                    @empty
                        <p class="empty">No concerns reported today.</p>
                    @endforelse
                </div>
            </div>
        @endif
    @endif
@endsection