@extends('layouts.guest')

@section('title', 'Log in')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/auth.css') }}">
@endpush

@section('content')
<div class="auth-page">
    <aside class="auth-aside">
        <a href="{{ route('landing') }}" class="auth-brand"><span class="brand-mark">T</span> TaskFlow</a>

        <div class="auth-quote">
            <h2>Welcome back. <span>Let's get things done.</span></h2>
            <p>Login panni unga tasks, board, dashboard ellaathaiyum continue pannunga.</p>

            <ul class="auth-points">
                <li><svg class="icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Unga tasks safe-ah irukku</li>
                <li><svg class="icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Passwords hashed, sessions secured</li>
                <li><svg class="icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Remember me option</li>
            </ul>
        </div>

        <p class="auth-foot">&copy; {{ date('Y') }} TaskFlow</p>
    </aside>

    <main class="auth-main">
        <div class="auth-theme">@include('partials.theme-toggle')</div>

        <div class="auth-card">
            <a href="{{ route('landing') }}" class="auth-mobile-brand"><span class="brand-mark">T</span> TaskFlow</a>

            <h1>Log in</h1>
            <p class="auth-sub">Account illaya? <a href="{{ route('register') }}" style="color: var(--accent); font-weight: 600;">Create one</a></p>

            <form method="POST" action="{{ route('login.store') }}" class="auth-form" novalidate>
                @csrf

                <div class="field">
                    <label class="label" for="email">Email</label>
                    <input class="input @error('email') is-invalid @enderror" id="email" type="email" name="email"
                           value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" autofocus>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="password">Password</label>
                    <div class="pw-wrap">
                        <input class="input @error('password') is-invalid @enderror" id="password" type="password"
                               name="password" placeholder="Enter your password" autocomplete="current-password">
                        <button type="button" class="pw-toggle" data-toggle-password="password" aria-label="Show password">
                            <svg class="icon" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="auth-row">
                    <label class="checkbox">
                        <input type="checkbox" name="remember" value="1"> Remember me
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block" data-loading="Signing in...">Log in</button>
            </form>
        </div>
    </main>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}" defer></script>
@endpush