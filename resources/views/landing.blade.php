@extends('layouts.guest')

@section('title', 'Plan. Prioritise. Perform.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/landing.css') }}">
@endpush

@section('content')
    {{-- Navbar --}}
    <header class="lp-nav">
        <div class="container lp-nav-inner">
            <a href="{{ route('landing') }}" class="lp-brand">
                <span class="brand-mark">T</span> TaskFlow
            </a>

            <nav class="lp-links">
                <a href="#features">Features</a>
                <a href="#how">How it works</a>
            </nav>

            <div class="lp-actions">
                @include('partials.theme-toggle')
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Open Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Log in</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Get started</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">&#10022; Your personal productivity workspace</span>
                <h1>Plan with clarity. <span>Finish</span> with confidence.</h1>
                <p class="lead">TaskFlow unga tasks-ah categories, priorities, due dates-oda organize panni, board view-la track panna help pannum. Simple. Fast. Beautiful.</p>

                <div class="hero-actions">
                    <a href="{{ route('register') }}" class="btn btn-gold btn-lg">Start for free</a>
                    <a href="#features" class="btn btn-ghost btn-lg">See features</a>
                </div>
                <p class="hero-note">No credit card. Setup 1 minute-kulla.</p>
            </div>

            <div class="hero-visual">
                <span class="float-chip chip-1">&#10003; 5 tasks done</span>
                <div class="hero-card">
                    <div class="hc-head">
                        <div>
                            <p class="hc-label">Today's progress</p>
                            <h3>68% complete</h3>
                        </div>
                        <span class="badge badge-success">On track</span>
                    </div>
                    <div class="progress"><div class="progress-fill" style="width: 68%"></div></div>

                    <div class="task-list">
                        <div class="task-item">
                            <div class="task-check done"></div>
                            <div class="task-body"><h4>Plan sprint goals</h4><p>Work</p></div>
                            <span class="badge badge-success">Done</span>
                        </div>
                        <div class="task-item">
                            <div class="task-check"></div>
                            <div class="task-body"><h4>Design review</h4><p>Work &middot; Today</p></div>
                            <span class="badge badge-danger">High</span>
                        </div>
                        <div class="task-item">
                            <div class="task-check"></div>
                            <div class="task-body"><h4>Read 20 pages</h4><p>Personal</p></div>
                            <span class="badge badge-info">In Progress</span>
                        </div>
                    </div>
                </div>
                <span class="float-chip chip-2">&#9201; 2 due today</span>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="section section-alt" id="features">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Features</span>
                <h2>Productive-ah irukka ellaam, oru idathula</h2>
                <p>Clutter illama, ungalukku venum-nu mattum.</p>
            </div>

            <div class="features">
                <div class="feature">
                    <div class="feature-icon"><svg class="icon" viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
                    <h3>Smart task lists</h3>
                    <p>Title, description, priority, status ellaam oru task-la. Filter and search easy.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon"><svg class="icon" viewBox="0 0 24 24"><path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7m0-18H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7m0-18v18"/></svg></div>
                    <h3>Kanban board</h3>
                    <p>To Do, In Progress, Done. Drag and drop panni status maathunga.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon"><svg class="icon" viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></div>
                    <h3>Color categories</h3>
                    <p>Work, Personal, Study. Ovvonnukum own color, paakkave clear.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon"><svg class="icon" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
                    <h3>Due dates</h3>
                    <p>Overdue tasks automatic-ah highlight aagum. Edhuvum miss aagaadhu.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon"><svg class="icon" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></div>
                    <h3>Insights</h3>
                    <p>Dashboard-la total, completed, overdue stats and chart.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon"><svg class="icon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg></div>
                    <h3>Light and dark</h3>
                    <p>Ungal kannukku comfortable-ah theme maathikkalam. Choice save aagum.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section class="section" id="how">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">How it works</span>
                <h2>3 steps-la start</h2>
            </div>

            <div class="steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <h3>Account create</h3>
                    <p>Name, email, password. 30 seconds.</p>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <h3>Tasks add</h3>
                    <p>Category, priority, due date set pannunga.</p>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <h3>Track and finish</h3>
                    <p>Board-la move panni, dashboard-la progress paarunga.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="container">
        <div class="cta-band">
            <h2>Ready to get organized?</h2>
            <p>Innaiku start pannunga. Naalaiku unga tasks-ah neenga control pannuveenga.</p>
            <a href="{{ route('register') }}" class="btn btn-gold btn-lg">Create free account</a>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="lp-footer">
        <div class="container lp-footer-inner">
            <a href="{{ route('landing') }}" class="lp-brand"><span class="brand-mark">T</span> TaskFlow</a>
            <p>&copy; {{ date('Y') }} TaskFlow. Built with Laravel.</p>
        </div>
    </footer>
@endsection