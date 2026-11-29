<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FFF8EF">
    <title>@yield('title') – NadiKita</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    <button id="menu" class="btn-s sage" type="button"
        onclick="document.querySelector('aside').classList.toggle('open')">Menu</button>

    <aside>
        <div class="logo">NadiKita</div>

        <a class="nav {{ request()->routeIs('dashboard') ? 'on' : '' }}" href="{{ route('dashboard') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1.5" />
                <rect x="14" y="3" width="7" height="7" rx="1.5" />
                <rect x="3" y="14" width="7" height="7" rx="1.5" />
                <rect x="14" y="14" width="7" height="7" rx="1.5" />
            </svg>
            Dashboard
        </a>

        <a class="nav {{ request()->routeIs('children.*') ? 'on' : '' }}" href="{{ route('children.index') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="9" cy="8" r="3.5" />
                <path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6" />
                <circle cx="17.5" cy="9" r="2.5" />
                <path d="M17 14.2c2.6.2 4.5 2 4.5 5" />
            </svg>
            Children
        </a>

        <a class="nav {{ request()->routeIs('attendance.*') ? 'on' : '' }}" href="{{ route('attendance.index') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 7v5l3 2" />
            </svg>
            Attendance
        </a>

        <a class="nav {{ request()->routeIs('records.*') ? 'on' : '' }}" href="{{ route('records.index') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="5" y="4" width="14" height="17" rx="2" />
                <path d="M9 2.5h6v3H9zM9 11h6M9 15h4" />
            </svg>
            Daily records
        </a>

        {{-- Only Management sees this link --}}
        @if (auth()->user()->role === 'Management')
            @php
                $openAlerts = \App\Models\Alert::where('status', '!=', 'Resolved')->count();
                $hasUrgent = \App\Models\Alert::where('risk', 'high')->where('status', '!=', 'Resolved')->exists();
            @endphp
            <a class="nav {{ request()->routeIs('alerts.*') ? 'on' : '' }}" href="{{ route('alerts.index') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 16V11a6 6 0 1 1 12 0v5l1.5 2h-15z" />
                    <path d="M10 21h4" />
                </svg>
                Alerts
                @if ($openAlerts)
                    <span class="badge {{ $hasUrgent ? 'urgent' : '' }}">{{ $openAlerts }}</span>
                @endif
            </a>
        @endif

        @php
            $nameParts = explode(' ', trim(auth()->user()->name));
            $initial = mb_strtoupper(mb_substr(end($nameParts), 0, 1));
        @endphp

        <div class="me">
            <div class="avatar">{{ $initial }}</div>
            <div class="meta">
                <b>{{ auth()->user()->name }}</b>
                <span>{{ auth()->user()->role }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button>Sign out</button>
            </form>
        </div>
    </aside>

    <main>
        {{-- Success message --}}
        @if (session('ok'))
            <div class="flash">{{ session('ok') }}</div>
        @endif

        {{-- Validation errors --}}
        @if ($errors->any() && !request()->routeIs('login'))
            <div class="flash bad">
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>

</body>

</html>