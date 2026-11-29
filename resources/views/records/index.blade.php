@extends('layouts.app')

@section('title', 'Daily records')

@section('content')
    <div class="top">
        <div>
            <h2>Daily records</h2>
            <p>Activities, staffing and concerns for {{ now()->format('j F Y') }}</p>
        </div>
    </div>

    <div class="tabs">
        <a href="{{ route('records.index', ['tab' => 'act']) }}" class="{{ $tab === 'act' ? 'on' : '' }}">Activities</a>
        <a href="{{ route('records.index', ['tab' => 'stf']) }}" class="{{ $tab === 'stf' ? 'on' : '' }}">Staffing &amp;
            occupancy</a>
        <a href="{{ route('records.index', ['tab' => 'con']) }}" class="{{ $tab === 'con' ? 'on' : '' }}">Concerns</a>
    </div>

    {{-- ================= ACTIVITIES ================= --}}
    @if ($tab === 'act')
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

    {{-- ================= STAFFING & OCCUPANCY ================= --}}
    @if ($tab === 'stf')
        <div class="grid2">
            <div class="card">
                <h3>Staff on duty</h3>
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
@endsection