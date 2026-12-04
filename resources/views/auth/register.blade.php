@extends('layouts.guest')

@section('title', 'Create account')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/auth.css') }}">
@endpush

@section('content')
<div class="auth-page">
    <aside class="auth-aside">
        <a href="{{ route('landing') }}" class="auth-brand"><span class="brand-mark">T</span> TaskFlow</a>

        <div class="auth-quote">
            <h2>Start organizing your work, <span>beautifully.</span></h2>
            <p>Free account create panni, unga tasks-ah oru premium workspace-la manage pannunga.</p>

            <ul class="auth-points">
                <li><svg class="icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Categories, priorities, due dates</li>
                <li><svg class="icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Kanban board with drag and drop</li>
                <li><svg class="icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Light and dark themes</li>
            </ul>
        </div>

        <p class="auth-foot">&copy; {{ date('Y') }} TaskFlow</p>
    </aside>

    <main class="auth-main">
        <div class="auth-theme">@include('partials.theme-toggle')</div>

        <div class="auth-card">
            <a href="{{ route('landing') }}" class="auth-mobile-brand"><span class="brand-mark">T</span> TaskFlow</a>

            <h1>Create account</h1>
            <p class="auth-sub">Already have an account? <a href="{{ route('login') }}" style="color: var(--accent); font-weight: 600;">Log in</a></p>

            <form method="POST" action="{{ route('register.store') }}" class="auth-form" novalidate>
                @csrf

                <div class="field">
                    <label class="label" for="name">Full name</label>
                    <input class="input @error('name') is-invalid @enderror" id="name" type="text" name="name"
                           value="{{ old('name') }}" placeholder="Gayathri" autocomplete="name" autofocus>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="email">Email</label>
                    <input class="input @error('email') is-invalid @enderror" id="email" type="email" name="email"
                           value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email">
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="password">Password</label>
                    <div class="pw-wrap">
                        <input class="input @error('password') is-invalid @enderror" id="password" type="password"
                               name="password" placeholder="Minimum 8 characters" autocomplete="new-password">
                        <button type="button" class="pw-toggle" data-toggle-password="password" aria-label="Show password">
                            <svg class="icon" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div class="strength" id="strength">
                        <div class="strength-bar"><div class="strength-fill"></div></div>
                        <div class="strength-text" id="strengthText"></div>
                    </div>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="password_confirmation">Confirm password</label>
                    <div class="pw-wrap">
                        <input class="input" id="password_confirmation" type="password" name="password_confirmation"
                               placeholder="Re-enter password" autocomplete="new-password">
                        <button type="button" class="pw-toggle" data-toggle-password="password_confirmation" aria-label="Show password">
                            <svg class="icon" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <span class="match-hint" id="matchHint"></span>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block" data-loading="Creating account...">Create account</button>
            </form>
        </div>
    </main>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}" defer></script>
@endpush