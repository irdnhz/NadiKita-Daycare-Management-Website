<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FFF8EF">
    <title>NadiKita – Every child seen. Every concern followed up.</title>
    <meta name="description"
        content="NadiKita helps daycare centres record the day, review alerts and document follow-up. A decision-support system for child welfare monitoring.">

    {{-- Lets the CSS know JavaScript is on, so the entrance animations can start hidden --}}
    <script>document.documentElement.classList.add('js')</script>

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>

<body>

    @php
        $arrow = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
    @endphp

    <div class="lp-bg" aria-hidden="true"><i></i><i></i><i></i></div>

    {{-- ================= NAVIGATION ================= --}}
    <header class="lp-nav" id="nav">
        <div class="lp-wrap">
            <a class="lp-logo" href="{{ url('/') }}">NadiKita</a>

            <nav class="lp-links" aria-label="Main">
                <a href="#features">Features</a>
                <a href="#how">How it works</a>
                <a href="#roles">Who uses it</a>
            </nav>

            @auth
                <a class="lp-btn sm" href="{{ route('dashboard') }}">Open dashboard {!! $arrow !!}</a>
            @else
                <a class="lp-btn sm" href="{{ route('login') }}">Sign in {!! $arrow !!}</a>
            @endauth
        </div>
    </header>

    <main>

        {{-- ================= HERO ================= --}}
        <section class="lp-hero" id="top">
            <div class="lp-wrap">
                <div>
                    <span class="lp-eyebrow"><i></i> Child welfare early-warning for daycare centres</span>

                    <h1 class="lp-h1">
                        <span class="w" style="--i:0">Every</span>
                        <span class="w" style="--i:1">child</span>
                        <span class="w" style="--i:2">seen.</span>
                        <span class="w" style="--i:3">Every</span>
                        <span class="w" style="--i:4">concern</span>
                        <em class="w" style="--i:5">followed up.</em>
                    </h1>

                    <p class="lp-lead">
                        NadiKita helps daycare staff and management record the day, review alerts and document what was
                        done.
                        People always make the final call.
                    </p>

                    <div class="lp-cta">
                        @auth
                            <a class="lp-btn" href="{{ route('dashboard') }}">Open dashboard {!! $arrow !!}</a>
                        @else
                            <a class="lp-btn" href="{{ route('login') }}">Sign in {!! $arrow !!}</a>
                        @endauth
                        <a class="lp-btn ghost" href="#how">See how it works</a>
                    </div>

                    <p class="lp-note">Prototype for a final year project. All data shown is simulated.</p>
                </div>

                {{-- Floating preview --}}
                <div class="lp-stage" id="stage">
                    <div class="lp-chip c1 lp-par" style="--k:34">
                        <span><b>✓</b> Aisyah checked in · 07:45</span>
                    </div>

                    <div class="lp-mock lp-par" style="--k:12">
                        <div class="lp-mock-top">
                            <b>Live occupancy</b>
                            <span class="lp-tag">Today</span>
                        </div>

                        <div class="lp-room">
                            <div><b>Infant Room</b><span>6 / 10</span></div>
                            <div class="lp-bar"><span style="--w:60%"></span></div>
                        </div>
                        <div class="lp-room">
                            <div><b>Toddler Room</b><span>11 / 15</span></div>
                            <div class="lp-bar"><span style="--w:73%"></span></div>
                        </div>
                        <div class="lp-room">
                            <div><b>Preschool Room</b><span>9 / 20</span></div>
                            <div class="lp-bar"><span style="--w:45%"></span></div>
                        </div>

                        <div class="lp-alert">
                            <i class="lp-dot"></i>
                            <div><b>C002 · Toddler Room</b><small>Distress audio over 30 minutes</small></div>
                            <span class="lp-risk">High</span>
                        </div>

                        <p class="lp-cap">Illustrative preview · simulated data</p>
                    </div>

                    <div class="lp-chip c2 lp-par" style="--k:26">
                        <span><b>★</b> Consider adding 1 more staff <em class="lp-mini">RULE-BASED</em></span>
                    </div>
                </div>
            </div>

            {{-- Scrolling ticker --}}
            @php
                $ticker = ['Timestamped attendance', 'Smart suggestions', 'Alert review', 'Daily records', 'Role-based access', 'Audit trail'];
            @endphp
            <div class="lp-marquee" aria-hidden="true">
                <div class="lp-track">
                    @foreach ([1, 2] as $copy)
                        @foreach ($ticker as $t)
                            <span>{{ $t }}</span>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ================= WHY IT MATTERS ================= --}}
        <section class="lp-sec" id="why">
            <div class="lp-wrap">
                <div class="lp-head reveal">
                    <p class="lp-kicker">Why it matters</p>
                    <h2>Monitoring still depends on people watching, reading and remembering.</h2>
                    <p>
                        CCTV records footage but does not say which situations need attention first, and incident notes
                        are often written by hand.
                        NadiKita brings the signals into one place, so concerns are seen earlier and followed up
                        properly.
                    </p>
                </div>

                <div class="lp-stats">
                    <div class="reveal" style="--d:0">
                        <div class="lp-stat">
                            <div class="n"><span class="count" data-to="34">34</span></div>
                            <p>child abuse cases recorded by JKM in TASKA between 2020 and 2024.</p>
                            <small>Source: KPWKM parliamentary response, 2025</small>
                        </div>
                    </div>
                    <div class="reveal" style="--d:1">
                        <div class="lp-stat">
                            <div class="n"><span class="count" data-to="3">3</span></div>
                            <p>risk levels (low, moderate and high), so the most urgent alert is seen first.</p>
                        </div>
                    </div>
                    <div class="reveal" style="--d:2">
                        <div class="lp-stat">
                            <div class="n"><span class="count" data-to="0">0</span></div>
                            <p>automatic decisions about abuse. Every alert is reviewed by a person.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= FEATURES ================= --}}
        <section class="lp-sec" id="features">
            <div class="lp-wrap">
                <div class="lp-head reveal">
                    <p class="lp-kicker">Features</p>
                    <h2>Everything a centre needs for the day, in one calm place.</h2>
                </div>

                @php
                    $features = [
                        [
                            '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
                            'Timestamped attendance',
                            'Check children in and out with the real time, see how long each has been present, and undo a mistake.',
                            null
                        ],
                        [
                            '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M19 17l.7 1.8 1.8.7-1.8.7L19 22l-.7-1.8-1.8-.7 1.8-.7z"/>',
                            'Smart suggestions',
                            'Plain rules flag a room with no staff, a ratio above target, a long stay or a late arrival. They suggest. People decide.',
                            'RULE-BASED'
                        ],
                        [
                            '<path d="M6 16V11a6 6 0 1 1 12 0v5l1.5 2h-15z"/><path d="M10 21h4"/>',
                            'Alert review',
                            'Open an alert, read the supporting data, set a status and outcome, and record the follow-up action.',
                            null
                        ],
                        [
                            '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 2.5h6v3H9zM9 11h6M9 15h4"/>',
                            'Daily records',
                            'Meals, naps, activities and concerns, each linked to the caregiver on duty.',
                            null
                        ],
                        [
                            '<path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
                            'Role-based access',
                            'Management and staff see only what they need, and the server enforces it, not just the menu.',
                            null
                        ],
                        [
                            '<path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/><path d="M12 8v4l3 2"/>',
                            'A clear audit trail',
                            'Original alerts are never edited. Every review is added as a new entry with the time and the reviewer.',
                            null
                        ],
                    ];
                @endphp

                <div class="lp-grid">
                    @foreach ($features as $i => [$icon, $title, $text, $pill])
                        <div class="reveal" style="--d:{{ $i % 3 }}">
                            <article class="lp-feat">
                                <div class="lp-ico"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icon !!}</svg></div>
                                <h3>{{ $title }}</h3>
                                <p>{{ $text }}</p>
                                @if ($pill)
                                    <span class="lp-pill">{{ $pill }}</span>
                                @endif
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ================= HOW IT WORKS ================= --}}
        <section class="lp-sec" id="how">
            <div class="lp-wrap lp-split">
                <div class="lp-head reveal">
                    <p class="lp-kicker">How it works</p>
                    <h2>From a warning sign to a recorded follow-up.</h2>
                    <p>NadiKita separates detection from decision-making. The system notices, and people decide.</p>
                </div>

                @php
                    $steps = [
                        ['Indicators are noticed', 'Audio distress, unusual staffing and repeated concerns are analysed by the independent reviewer side of the system.'],
                        ['A timestamped alert is created', 'Each alert keeps the child ID, what triggered it, the risk level (low, moderate or high) and the supporting data.'],
                        ['Management reviews it', 'Management opens the alert, reads the data, gives an explanation and sets the status to New, Under Review or Resolved.'],
                        ['The follow-up is recorded', 'The action taken stays in the history, so it is always clear what was done and when.'],
                    ];
                @endphp

                <div class="lp-steps">
                    @foreach ($steps as $i => [$title, $text])
                        <div class="lp-step">
                            <div class="lp-num">{{ $i + 1 }}</div>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ================= ROLES ================= --}}
        <section class="lp-sec" id="roles">
            <div class="lp-wrap">
                <div class="lp-head reveal">
                    <p class="lp-kicker">Who uses it</p>
                    <h2>The right view for the right person.</h2>
                </div>

                <div class="lp-roles">
                    <div class="reveal" style="--d:0">
                        <article class="lp-role dark">
                            <h3>Management</h3>
                            <p>Oversees the centre and decides what happens next.</p>
                            <ul>
                                <li>Dashboard with alert numbers and a red banner for urgent alerts</li>
                                <li>Review alerts, give an explanation and set the status</li>
                                <li>Record the outcome and the follow-up action</li>
                                <li>Add, update and deactivate child profiles</li>
                                <li>Check children in and out</li>
                                <li>View the daily records that staff enter</li>
                            </ul>
                        </article>
                    </div>

                    <div class="reveal" style="--d:1">
                        <article class="lp-role">
                            <h3>Daycare staff</h3>
                            <p>Keeps the records accurate, as the day happens.</p>
                            <ul>
                                <li>Add, update and deactivate child profiles</li>
                                <li>Check children in and out</li>
                                <li>Log activities, meals and naps</li>
                                <li>Update staffing and who is on duty in each room</li>
                                <li>Report concerns linked to the caregiver on duty</li>
                                <li class="no">Alerts are management only, and the server blocks the page</li>
                            </ul>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= CALL TO ACTION ================= --}}
        <section class="lp-sec" style="padding-top:30px">
            <div class="lp-wrap">
                <div class="reveal">
                    <div class="lp-band">
                        <i></i><i></i>
                        <h2>See how the centre is doing today.</h2>
                        <p>Sign in with a demo account to explore attendance, daily records and alert review.</p>
                        @auth
                            <a class="lp-btn" href="{{ route('dashboard') }}">Open dashboard {!! $arrow !!}</a>
                        @else
                            <a class="lp-btn" href="{{ route('login') }}">Sign in {!! $arrow !!}</a>
                        @endauth
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer class="lp-foot">
        <div class="lp-wrap">
            <span>NadiKita · Final Year Project, BIIT 4321 (FYP 1) · Supports SDG 3 and SDG 16</span>
            <span>A decision-support system. It never decides that abuse has occurred.</span>
        </div>
    </footer>

    <script>
            (() => {
                const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
                const $ = (s, c = document) => c.querySelector(s);
                const $$ = (s, c = document) => [...c.querySelectorAll(s)];

                // 1. Start the hero entrance on the next frames
                const hero = $('.lp-hero');
                requestAnimationFrame(() => requestAnimationFrame(() => hero.classList.add('in')));

                // 2. Numbers start at 0 and count up when revealed
                if (!reduce) $$('.count').forEach(el => { el.textContent = '0'; });

                function countUp(el) {
                    const to = Number(el.dataset.to);
                    if (reduce || to === 0) { el.textContent = to; return; }
                    const start = performance.now(), dur = 1400;
                    const step = now => {
                        const p = Math.min(1, (now - start) / dur);
                        el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));   // ease-out
                        if (p < 1) requestAnimationFrame(step);
                    };
                    requestAnimationFrame(step);
                }

                // 3. Reveal sections as they scroll into view
                const io = new IntersectionObserver(entries => {
                    entries.forEach(e => {
                        if (!e.isIntersecting) return;
                        e.target.classList.add('in');
                        $$('.count', e.target).forEach(countUp);
                        io.unobserve(e.target);
                    });
                }, { threshold: 0.15, rootMargin: '0px 0px -6% 0px' });
                $$('.reveal').forEach(el => io.observe(el));

                // 4. Nav background and the "how it works" progress line
                const nav = $('#nav');
                const steps = $('.lp-steps');
                let queued = false;

                function update() {
                    queued = false;
                    nav.classList.toggle('scrolled', scrollY > 24);

                    if (steps) {
                        const r = steps.getBoundingClientRect();

                        // only do the work while the steps are near the screen
                        if (r.bottom > -300 && r.top < innerHeight + 300) {
                            const p = Math.min(1, Math.max(0, (innerHeight * 0.65 - r.top) / r.height));
                            steps.style.setProperty('--p', p.toFixed(3));
                            $$('.lp-step', steps).forEach(s =>
                                s.classList.toggle('on', s.getBoundingClientRect().top < innerHeight * 0.65));
                        }
                    }
                }
                addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(update); } }, { passive: true });
                addEventListener('resize', update);
                update();

                // 5. Gentle mouse parallax on the hero preview (mouse devices only)
                const stage = $('#stage');
                if (stage && !reduce && matchMedia('(hover: hover)').matches) {
                    let tx = 0, ty = 0, cx = 0, cy = 0, raf = null;

                    function glide() {
                        cx += (tx - cx) * 0.08;     // move 8% of the remaining distance each frame
                        cy += (ty - cy) * 0.08;
                        stage.style.setProperty('--mx', cx.toFixed(4));
                        stage.style.setProperty('--my', cy.toFixed(4));

                        // keep going until it has almost arrived, then stop (saves battery)
                        raf = (Math.abs(tx - cx) > 0.001 || Math.abs(ty - cy) > 0.001)
                            ? requestAnimationFrame(glide) : null;
                    }

                    hero.addEventListener('pointermove', e => {
                        const r = stage.getBoundingClientRect();
                        tx = (e.clientX - (r.left + r.width / 2)) / r.width;
                        ty = (e.clientY - (r.top + r.height / 2)) / r.height;
                        if (!raf) raf = requestAnimationFrame(glide);
                    });

                    hero.addEventListener('pointerleave', () => {
                        tx = 0; ty = 0;
                        if (!raf) raf = requestAnimationFrame(glide);
                    });
                }
            })();
    </script>
</body>

</html>