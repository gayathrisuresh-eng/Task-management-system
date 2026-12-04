<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') | {{ config('app.name') }}</title>

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/errors.css') }}">

    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
    <main class="error-page">
        <div class="error-card">
            <span class="brand-mark">T</span>
            <p class="error-code">@yield('code')</p>
            <h1>@yield('title')</h1>
            <p class="error-msg">@yield('message')</p>

            <div class="error-actions">
                <a href="{{ url('/') }}" class="btn btn-primary">Go home</a>
                <a href="{{ url('/dashboard') }}" class="btn btn-ghost">Dashboard</a>
            </div>
        </div>
    </main>
</body>
</html>