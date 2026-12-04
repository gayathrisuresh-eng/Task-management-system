<header class="topbar">
    <div class="topbar-left">
        <button class="icon-btn menu-btn" id="menuBtn" aria-label="Open menu">
            <svg class="icon" viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <h2 class="topbar-title">@yield('title', 'Dashboard')</h2>
    </div>

    <div class="topbar-right">
                @php $topSearch = request()->query('search'); @endphp
        <form class="search-box" method="GET" action="{{ route('tasks.index') }}" role="search">
            <svg class="icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" name="search" value="{{ is_string($topSearch) ? $topSearch : '' }}"
                   placeholder="Search tasks..." maxlength="100" aria-label="Search tasks">
        </form>

        <button class="icon-btn" id="themeToggle" aria-label="Toggle theme">
            <svg class="icon icon-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            <svg class="icon icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        </button>

               <a href="{{ route('profile.edit') }}" class="avatar" aria-label="Profile">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</a>
    </div>
</header>