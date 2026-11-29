@extends('layouts.app')

@section('title', $alert->reference)

@section('content')
    <p><a href="{{ route('alerts.index') }}">← Back to alerts</a></p>

    <div class="top">
        <div>
            <h2>{{ $alert->reference }}</h2>
            <p><b>{{ $alert->child->name }}</b> ({{ $alert->child->code }}) ·
                {{ $alert->detected_at->format('j F Y, H:i') }}</p>
        </div>
        <div>
            <span class="tag {{ $alert->risk }}">{{ $alert->risk }} risk</span>
            <span class="tag {{ $alert->status_class }}">{{ $alert->status }}</span>
        </div>
    </div>

    <div class="grid2">
        {{-- Left: the original alert and its history --}}
        <div class="card">
            @if ($alert->is_urgent)
                <p class="urgent-note">⚠ High risk. Please review as soon as possible.</p>
            @endif

            <div class="data-box {{ $alert->is_urgent ? 'urgent' : '' }}">
                <b>Triggered by:</b> {{ $alert->source }}<br>
                {{ $alert->details }}
            </div>

            <h3 style="margin-top:18px">Review history</h3>
            @forelse ($alert->reviews as $r)
                <div class="log">
                    <small>{{ $r->created_at->format('j M, H:i') }} · {{ $r->user?->name ?? 'Unknown' }}</small><br>
                    <b>{{ $r->status }}</b> · {{ $r->outcome }}<br>
                    {{ $r->explanation }}
                    @if ($r->follow_up)
                        <br><small>Follow-up: {{ $r->follow_up }}</small>
                    @endif
                </div>
            @empty
                <p class="empty">No reviews yet.</p>
            @endforelse
        </div>

        {{-- Right: the review form --}}
        <form class="card" method="POST" action="{{ route('alerts.review', $alert) }}">
            @csrf
            <h3>Add a review</h3>

            <label for="status">Status</label>
            <select id="status" name="status">
                @foreach ($statuses as $s)
                    <option {{ old('status', $alert->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>

            <label for="outcome">Review outcome</label>
            <select id="outcome" name="outcome">
                @foreach ($outcomes as $o)
                    <option {{ old('outcome') === $o ? 'selected' : '' }}>{{ $o }}</option>
                @endforeach
            </select>

            <label for="explanation">Explanation</label>
            <textarea id="explanation" name="explanation" rows="3" required
                placeholder="What did you find?">{{ old('explanation') }}</textarea>

            <label for="follow_up">Follow-up action</label>
            <textarea id="follow_up" name="follow_up" rows="2"
                placeholder="e.g. Spoke to caregiver, informed parent">{{ old('follow_up') }}</textarea>

            <p class="note">The original alert stays unchanged. Your review is added as a new entry.</p>

            <button class="btn">Save review</button>
        </form>
    </div>
@endsection