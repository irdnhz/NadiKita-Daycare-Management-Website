@extends('layouts.app')

@section('title', 'Alerts')

@section('content')
    <div class="top">
        <div>
            <h2>Alerts</h2>
            <p>Sent from the independent reviewer site. These are indicators only and do not prove abuse or neglect.</p>
        </div>
    </div>

    <div class="tabs">
        @foreach (['All', 'New', 'Under Review', 'Resolved'] as $f)
            <a href="{{ route('alerts.index', $f === 'All' ? [] : ['status' => $f]) }}"
                class="{{ $filter === $f ? 'on' : '' }}">{{ $f }}</a>
        @endforeach
    </div>

    @forelse ($alerts as $a)
        <a class="alert-row {{ $a->is_urgent ? 'urgent' : '' }}" href="{{ route('alerts.show', $a) }}">
            <span class="dot {{ $a->risk }}"></span>
            <div class="info">
                <b>{{ $a->child->name }}</b>
                <small>{{ $a->reference }} · {{ $a->detected_at->format('j M, H:i') }}</small><br>
                <small>{{ $a->source }}</small>
            </div>
            <span class="tag {{ $a->risk }}">{{ $a->risk }}</span>
            <span class="tag {{ $a->status_class }}">{{ $a->status }}</span>
        </a>
    @empty
        <div class="card empty-state">
            @include('partials.art-empty')
            <p>No alerts with this status.</p>
        </div>
    @endforelse
@endsection