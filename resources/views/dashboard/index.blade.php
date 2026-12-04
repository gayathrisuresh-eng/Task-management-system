@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/dashboard.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ $greeting }}, {{ $firstName }} &#128075;</h1>
            <p>{{ now()->format('l, d F Y') }} &middot; {{ $stats['due_today'] }} due today</p>
        </div>
        <a href="{{ route('tasks.index') }}#new" class="btn btn-primary">+ New task</a>
    </div>

    {{-- Stat cards --}}
    <div class="grid-stats">
        <a href="{{ route('tasks.index') }}" class="stat-card">
            <div class="stat-icon gold"><svg class="icon" viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
            <div>
                <p class="stat-label">Total tasks</p>
                <h3 class="stat-value" data-count="{{ $stats['all'] }}">{{ $stats['all'] }}</h3>
            </div>
        </a>

        <a href="{{ route('tasks.index', ['status' => 'in_progress']) }}" class="stat-card">
            <div class="stat-icon blue"><svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
            <div>
                <p class="stat-label">In progress</p>
                <h3 class="stat-value" data-count="{{ $stats['in_progress'] }}">{{ $stats['in_progress'] }}</h3>
            </div>
        </a>

        <a href="{{ route('tasks.index', ['status' => 'done']) }}" class="stat-card">
            <div class="stat-icon green"><svg class="icon" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
            <div>
                <p class="stat-label">Completed</p>
                <h3 class="stat-value" data-count="{{ $stats['done'] }}">{{ $stats['done'] }}</h3>
            </div>
        </a>

        <a href="{{ route('tasks.index', ['due' => 'overdue']) }}" class="stat-card">
            <div class="stat-icon red"><svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
            <div>
                <p class="stat-label">Overdue</p>
                <h3 class="stat-value" data-count="{{ $stats['overdue'] }}">{{ $stats['overdue'] }}</h3>
            </div>
        </a>
    </div>

    @if ($stats['all'] === 0)
        <div class="card empty-state">
            <div class="empty-icon">&#128640;</div>
            <h3>Unga first task create pannunga</h3>
            <p>Task create panna, inga stats, charts, progress ellaam varum.</p>
            <a href="{{ route('tasks.index') }}#new" class="btn btn-gold">Create first task</a>
        </div>
    @else
        {{-- Chart data: JSON, attribute-la safe-ah --}}
        <div id="dashboardData" hidden data-chart="{{ json_encode($chart) }}"></div>

        {{-- Row 1: weekly + status --}}
        <div class="dash-grid">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3>Completed this week</h3>
                        <p class="card-sub">{{ $weekTotal }} {{ $weekTotal === 1 ? 'task' : 'tasks' }} in the last 7 days</p>
                    </div>
                </div>
                <div class="chart-box"><canvas id="weekChart" role="img" aria-label="Tasks completed in the last 7 days"></canvas></div>
            </div>

            <div class="card">
                <div class="card-header"><h3>Status overview</h3></div>
                <div class="chart-box"><canvas id="statusChart" role="img" aria-label="Tasks by status"></canvas></div>
            </div>
        </div>

        {{-- Row 2: needs attention + ring + priority --}}
        <div class="dash-grid">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3>Needs attention</h3>
                        <p class="card-sub">Open tasks, nearest due date first</p>
                    </div>
                    <a href="{{ route('tasks.index', ['sort' => 'due']) }}" class="btn btn-ghost btn-sm">View all</a>
                </div>

                @if ($upcoming->isEmpty())
                    <p class="empty-inline">Due date irukkura open tasks illa. &#127881;</p>
                @else
                    <div class="mini-list">
                        @foreach ($upcoming as $task)
                            <div class="mini-item">
                                <span class="dot-priority dot-{{ $task->priority }}"
                                      title="{{ \App\Models\Task::PRIORITIES[$task->priority] ?? '' }} priority"></span>
                                <div class="mini-main">
                                    <h4>{{ $task->title }}</h4>
                                    <div class="mini-meta">
                                        @if ($task->category)
                                            <span class="cat-chip" style="--cat: {{ $task->category->color }}">{{ $task->category->name }}</span>
                                        @else
                                            <span class="text-muted">No category</span>
                                        @endif
                                        <span class="badge {{ $task->statusBadge() }}">{{ \App\Models\Task::STATUSES[$task->status] ?? $task->status }}</span>
                                    </div>
                                </div>
                                <span class="mini-date {{ $task->isOverdue() ? 'overdue' : '' }}">
                                    {{ $task->isOverdue() ? 'Overdue &middot; ' : '' }}{{ $task->dueLabel() }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="dash-stack">
                <div class="card">
                    <div class="card-header"><h3>Completion</h3></div>
                    <div class="ring-wrap">
                        <div class="ring" style="--p: {{ $stats['completion'] }}">
                            <span>{{ $stats['completion'] }}%</span>
                        </div>
                        <div class="ring-text">
                            <strong>{{ $stats['done'] }} of {{ $stats['all'] }} done</strong>
                            <p>{{ $stats['open'] }} {{ $stats['open'] === 1 ? 'task' : 'tasks' }} innum open.</p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h3>Open by priority</h3></div>
                    @foreach ($priorities as $p)
                        <div class="bar-row">
                            <div class="bar-head"><span>{{ $p['label'] }}</span><span>{{ $p['count'] }}</span></div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width: {{ $p['percent'] }}%; --bar: var(--{{ $p['color'] }})"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Row 3: category chart + recently completed --}}
        <div class="dash-grid even">
            <div class="card">
                <div class="card-header"><h3>Tasks by category</h3></div>
                @if (count($chart['categories']['labels']) > 0)
                    <div class="chart-box"><canvas id="categoryChart" role="img" aria-label="Tasks by category"></canvas></div>
                @else
                    <p class="empty-inline">Category data illa.</p>
                @endif
            </div>

            <div class="card">
                <div class="card-header"><h3>Recently completed</h3></div>
                @if ($recentDone->isEmpty())
                    <p class="empty-inline">Innum edhuvum complete aagala.</p>
                @else
                    <div class="mini-list">
                        @foreach ($recentDone as $task)
                            <div class="mini-item">
                                <span class="done-check"><svg class="icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
                                <div class="mini-main">
                                    <h4>{{ $task->title }}</h4>
                                    <div class="mini-meta">
                                        @if ($task->category)
                                            <span class="cat-chip" style="--cat: {{ $task->category->color }}">{{ $task->category->name }}</span>
                                        @endif
                                        <span class="text-muted">{{ $task->completed_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer></script>
    <script src="{{ asset('js/dashboard.js') }}" defer></script>
@endpush