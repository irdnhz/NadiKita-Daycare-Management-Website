@extends('layouts.app')

@section('title', 'Attendance')

@section('content')
    <div class="top">
        <div>
            <h2>Attendance</h2>
            <p>{{ now()->format('l, j F Y') }}</p>
        </div>
    </div>

    {{-- Number cards --}}
    <div class="att-strip">
        <div class="pill-stat"><small>Present now</small>
            <div class="num">{{ $stats['present'] }}</div>
        </div>
        <div class="pill-stat"><small>Not arrived</small>
            <div class="num">{{ $stats['waiting'] }}</div>
        </div>
        <div class="pill-stat"><small>Picked up</small>
            <div class="num">{{ $stats['left'] }}</div>
        </div>
        <div class="pill-stat"><small>Time now</small>
            <div class="num clock">{{ now()->format('H:i') }}</div>
        </div>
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

    {{-- One row per active child --}}
    @forelse ($rows as $r)
        @php
            $c = $r['child'];
        @endphp

        <div class="att-row {{ $r['state'] }}">
            <div class="who">
                <b>{{ $c->name }}</b><br>
                <small>{{ $c->age_group }} Room</small>
            </div>

            <div class="times">
                @if ($r['att']?->checked_in_at)
                    In <b>{{ $r['att']->checked_in_at->format('H:i') }}</b>
                @else
                    Not arrived
                @endif

                @if ($r['att']?->checked_out_at)
                    · Out <b>{{ $r['att']->checked_out_at->format('H:i') }}</b>
                @endif

                @if ($r['state'] !== 'wait')
                    <div class="bar"><span class="{{ $r['long'] ? 'hot' : '' }}" style="width:{{ $r['pct'] }}%"></span></div>
                    <small>{{ $r['dur'] }} attended{{ $r['long'] ? ' · long stay' : '' }}</small>
                @endif
            </div>

            <div class="btns">
                @if ($r['state'] === 'wait')
                    <form method="POST" action="{{ route('attendance.in', $c) }}">
                        @csrf
                        <button class="btn-s sage">Check in</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('attendance.undo', $c) }}">
                        @csrf
                        <button class="btn-s soft">Undo</button>
                    </form>

                    @if ($r['state'] === 'in')
                        <form method="POST" action="{{ route('attendance.out', $c) }}">
                            @csrf
                            <button class="btn-s">Check out</button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    @empty
        <div class="card">
            <p class="empty">No active children.</p>
        </div>
    @endforelse

    {{-- Refresh every minute so times and suggestions stay current --}}
    <script>setTimeout(() => location.reload(), 60000);</script>
@endsection