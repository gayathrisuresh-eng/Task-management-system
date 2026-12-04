<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="tasks-url" content="{{ route('tasks.index') }}">
    <title>@yield('title', 'Dashboard') | {{ config('app.name') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    {{-- Global CSS (order mukkiyam) --}}
    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">

    {{-- Page specific CSS --}}
    @stack('styles')

    {{-- Theme script in head: white flash varaadhu --}}
    <script src="{{ asset('js/theme.js') }}"></script>
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
</head>
<body>
     @include('partials.flash')
    <div class="app-shell">
        @include('partials.sidebar')

        <div class="main">
            @include('partials.topbar')

            <main class="page">
                @yield('content')
            </main>
        </div>
    </div>

    <div class="overlay" id="overlay"></div>
    <script src="{{ asset('js/api.js') }}" defer></script>
    <script src="{{ asset('js/modal.js') }}" defer></script>
    <script src="{{ asset('js/toast.js') }}" defer></script>
    <script src="{{ asset('js/shortcuts.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
  
</body>
</html>