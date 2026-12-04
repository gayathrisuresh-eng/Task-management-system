@extends('layouts.app')

@section('title', 'Profile')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/profile.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>Profile</h1>
            <p>Account details, password, settings.</p>
        </div>
    </div>

    <div class="profile-grid">
        <aside class="card profile-summary">
            <div class="avatar xl">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <h3>{{ $user->name }}</h3>
            <p>{{ $user->email }}</p>

            <dl class="profile-meta">
                <div><dt>Member since</dt><dd>{{ $user->created_at->format('d M Y') }}</dd></div>
                <div><dt>Tasks</dt><dd>{{ $taskCount }}</dd></div>
                <div><dt>Categories</dt><dd>{{ $categoryCount }}</dd></div>
            </dl>
        </aside>

        <div class="profile-stack">
            {{-- Profile information --}}
            <section class="card">
                <div class="card-header"><h3>Profile information</h3></div>
                <form method="POST" action="{{ route('profile.update') }}" class="auth-form" novalidate>
                    @csrf
                    @method('PATCH')

                    <div class="field">
                        <label class="label" for="name">Full name</label>
                        <input class="input @error('name') is-invalid @enderror" id="name" type="text" name="name"
                               value="{{ old('name', $user->name) }}" autocomplete="name">
                        @error('name') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="email">Email</label>
                        <input class="input @error('email') is-invalid @enderror" id="email" type="email" name="email"
                               value="{{ old('email', $user->email) }}" autocomplete="email">
                        @error('email') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary" data-loading="Saving...">Save changes</button>
                </form>
            </section>

            {{-- Change password --}}
            <section class="card">
                <div class="card-header"><h3>Change password</h3></div>
                <form method="POST" action="{{ route('profile.password') }}" class="auth-form" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label class="label" for="current_password">Current password</label>
                        <div class="pw-wrap">
                            <input class="input @error('current_password', 'password') is-invalid @enderror"
                                   id="current_password" type="password" name="current_password" autocomplete="current-password">
                            <button type="button" class="pw-toggle" data-toggle-password="current_password" aria-label="Show password">
                                <svg class="icon" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('current_password', 'password') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="password">New password</label>
                        <div class="pw-wrap">
                            <input class="input @error('password', 'password') is-invalid @enderror"
                                   id="password" type="password" name="password" placeholder="Minimum 8 characters" autocomplete="new-password">
                            <button type="button" class="pw-toggle" data-toggle-password="password" aria-label="Show password">
                                <svg class="icon" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        <div class="strength" id="strength">
                            <div class="strength-bar"><div class="strength-fill"></div></div>
                            <div class="strength-text" id="strengthText"></div>
                        </div>
                        @error('password', 'password') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="password_confirmation">Confirm new password</label>
                        <div class="pw-wrap">
                            <input class="input" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
                            <button type="button" class="pw-toggle" data-toggle-password="password_confirmation" aria-label="Show password">
                                <svg class="icon" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        <span class="match-hint" id="matchHint"></span>
                    </div>

                    <button type="submit" class="btn btn-primary" data-loading="Updating...">Update password</button>
                </form>
            </section>

            {{-- Danger zone --}}
            <section class="card danger-zone">
                <div class="card-header"><h3>Delete account</h3></div>
                <p>Account delete panna, ungaloda ella tasks, categories-um permanent-ah poidum. Idhai undo panna mudiyaadhu.</p>
                <button type="button" class="btn btn-danger" data-modal-open="deleteAccountModal">Delete my account</button>
            </section>
        </div>
    </div>

    {{-- Delete account modal --}}
    <div class="modal" id="deleteAccountModal" aria-hidden="true">
        <div class="modal-backdrop" data-modal-close></div>

        <div class="modal-dialog sm" role="dialog" aria-modal="true" aria-labelledby="deleteAccountTitle">
            <div class="modal-header"><h3 id="deleteAccountTitle">Delete account?</h3></div>
            <p>Confirm panna ungaloda password type pannunga.</p>

            <form method="POST" action="{{ route('profile.destroy') }}" novalidate style="margin-top: 1rem;">
                @csrf
                @method('DELETE')

                <div class="field">
                    <label class="label" for="deletePassword">Password</label>
                    <input class="input @error('password', 'deletion') is-invalid @enderror"
                           id="deletePassword" type="password" name="password" data-autofocus autocomplete="current-password">
                    @error('password', 'deletion') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete permanently</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @if ($errors->deletion->any())
        <script>
            window.TaskFlow = window.TaskFlow || {};
            window.TaskFlow.reopenProfileModal = 'deleteAccountModal';
        </script>
    @endif
    <script src="{{ asset('js/auth.js') }}" defer></script>
    <script src="{{ asset('js/profile.js') }}" defer></script>
@endpush