@extends('layouts.app')

@section('title', 'My Tasks')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/tasks.css') }}">
@endpush

@section('content')
    @php
        $activeStatus = array_key_exists($filters['status'], \App\Models\Task::STATUSES) ? $filters['status'] : '';

        $tabs = [
            ''            => ['label' => 'All',         'count' => $stats['all']],
            'todo'        => ['label' => 'To Do',       'count' => $stats['todo']],
            'in_progress' => ['label' => 'In Progress', 'count' => $stats['in_progress']],
            'done'        => ['label' => 'Done',        'count' => $stats['done']],
        ];

        // Active filter chips
        $chips = [];
        if ($filters['search'] !== '') {
            $chips['search'] = 'Search: ' . $filters['search'];
        }
        if ($filters['category'] === 'none') {
            $chips['category'] = 'No category';
        } elseif ($filters['category'] !== '' && $categories->firstWhere('id', (int) $filters['category'])) {
            $chips['category'] = $categories->firstWhere('id', (int) $filters['category'])->name;
        }
        if (isset(\App\Models\Task::PRIORITIES[$filters['priority']])) {
            $chips['priority'] = \App\Models\Task::PRIORITIES[$filters['priority']] . ' priority';
        }
        if (isset(\App\Models\Task::DUE_FILTERS[$filters['due']])) {
            $chips['due'] = \App\Models\Task::DUE_FILTERS[$filters['due']];
        }
    @endphp

    <div class="page-header">
        <div>
            <h1>My Tasks</h1>
            <p><span data-stat="open">{{ $stats['todo'] + $stats['in_progress'] }}</span> open &middot; <span data-stat="done">{{ $stats['done'] }}</span> completed</p>
        </div>
        <button type="button" class="btn btn-primary" data-task-create>+ New task</button>
    </div>

    {{-- Status tabs --}}
    <nav class="status-tabs" aria-label="Filter by status">
        @foreach ($tabs as $key => $tab)
            <a href="{{ route('tasks.index', array_merge(request()->except(['status', 'page']), $key !== '' ? ['status' => $key] : [])) }}"
               class="status-tab {{ $activeStatus === $key ? 'active' : '' }}">
                {{ $tab['label'] }} <span class="count" data-tab-count="{{ $key === '' ? 'all' : $key }}">{{ $tab['count'] }}</span>
            </a>
        @endforeach
    </nav>

    {{-- Filter bar --}}
    <form method="GET" action="{{ route('tasks.index') }}" id="filterForm" class="filter-bar">
        <input type="hidden" name="status" value="{{ $activeStatus }}">

        <div class="filter-search">
            <svg class="icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input class="input" type="text" name="search" value="{{ $filters['search'] }}"
                   placeholder="Search title or description..." maxlength="100" autocomplete="off">
        </div>

        <select class="select" name="category" data-autosubmit aria-label="Category">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ (string) $filters['category'] === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
            <option value="none" {{ $filters['category'] === 'none' ? 'selected' : '' }}>No category</option>
        </select>

        <select class="select" name="priority" data-autosubmit aria-label="Priority">
            <option value="">All priorities</option>
            @foreach (\App\Models\Task::PRIORITIES as $value => $label)
                <option value="{{ $value }}" {{ $filters['priority'] === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <select class="select" name="due" data-autosubmit aria-label="Due date">
            <option value="">Any due date</option>
            @foreach (\App\Models\Task::DUE_FILTERS as $value => $label)
                <option value="{{ $value }}" {{ $filters['due'] === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <select class="select" name="sort" data-autosubmit aria-label="Sort by">
            @foreach (\App\Models\Task::SORTS as $value => $label)
                <option value="{{ $value }}" {{ ($filters['sort'] ?: 'smart') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </form>

    {{-- Active filter chips --}}
    @if (count($chips) > 0)
        <div class="filter-chips">
            @foreach ($chips as $key => $text)
                <span class="fchip">
                    {{ $text }}
                    <a href="{{ route('tasks.index', request()->except([$key, 'page'])) }}" aria-label="Remove filter">&times;</a>
                </span>
            @endforeach
            <a href="{{ route('tasks.index') }}" class="clear-all">Clear all</a>
        </div>
    @endif

    @if ($hasFilters)
        <p class="results-meta">{{ $tasks->total() }} {{ $tasks->total() === 1 ? 'task' : 'tasks' }} found</p>
    @endif

    {{-- Task list --}}
    @if ($tasks->isEmpty())
        @if ($hasFilters)
            <div class="card empty-state">
                <div class="empty-icon">&#128269;</div>
                <h3>Match aagura tasks illa</h3>
                <p>Vera search / filters try pannunga.</p>
                <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Clear filters</a>
            </div>
        @else
            <div class="card empty-state">
                <div class="empty-icon">&#9989;</div>
                <h3>Innum tasks illa</h3>
                <p>Mudhal task create panni, unga work-ah organize pannunga.</p>
                <button type="button" class="btn btn-gold" data-task-create>Create first task</button>
            </div>
        @endif
    @else
        <div class="task-rows" data-status-filter="{{ $activeStatus }}" data-due-filter="{{ $filters['due'] }}">
            @foreach ($tasks as $task)
               <div class="task-row {{ $task->status === 'done' ? 'is-done' : '' }}" data-task-id="{{ $task->id }}">

                    <form method="POST" action="{{ route('tasks.toggle', $task) }}" data-toggle-form>
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="task-check-btn {{ $task->status === 'done' ? 'done' : '' }}"
                                aria-label="Toggle complete">
                            @if ($task->status === 'done')
                                <svg class="icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            @endif
                        </button>
                    </form>

                    <div class="task-main">
                        <h4 class="task-title">{{ $task->title }}</h4>

                        @if ($task->description)
                            <p class="task-desc">{{ \Illuminate\Support\Str::limit($task->description, 110) }}</p>
                        @endif

                        <div class="task-tags">
                            @if ($task->category)
                                <span class="cat-chip" style="--cat: {{ $task->category->color }}">{{ $task->category->name }}</span>
                            @else
                                <span class="no-category">No category</span>
                            @endif

                            <span class="badge {{ $task->priorityBadge() }}">{{ \App\Models\Task::PRIORITIES[$task->priority] ?? $task->priority }}</span>
                            <span class="badge {{ $task->statusBadge() }}" data-status-badge>{{ \App\Models\Task::STATUSES[$task->status] ?? $task->status }}</span>

                                                        @if ($task->due_date)
                                <span class="due {{ $task->isOverdue() ? 'overdue' : '' }}" data-due>
                                    <svg class="icon" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    {{ $task->dueLabel() }}
                                </span>
                                <span class="badge badge-danger" data-overdue-badge {{ $task->isOverdue() ? '' : 'hidden' }}>Overdue</span>
                            @endif
                        </div>
                    </div>

                    <div class="task-actions">
                        <button type="button" class="icon-btn sm" aria-label="Edit task"
                                data-task-edit
                                data-id="{{ $task->id }}"
                                data-url="{{ route('tasks.update', $task) }}"
                                data-title="{{ $task->title }}"
                                data-description="{{ $task->description }}"
                                data-category="{{ $task->category_id }}"
                                data-priority="{{ $task->priority }}"
                                data-status="{{ $task->status }}"
                                data-due="{{ $task->due_date?->format('Y-m-d') }}">
                            <svg class="icon" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                        </button>

                        <button type="button" class="icon-btn sm danger" aria-label="Delete task"
                                data-task-delete
                                data-url="{{ route('tasks.destroy', $task) }}"
                                data-title="{{ $task->title }}">
                            <svg class="icon" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $tasks->links('pagination.taskflow') }}
    @endif

    {{-- Create / Edit modal --}}
    <div class="modal" id="taskModal" aria-hidden="true">
        <div class="modal-backdrop" data-modal-close></div>

        <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="taskModalTitle">
            <div class="modal-header">
                <h3 id="taskModalTitle">New task</h3>
                <button type="button" class="icon-btn" data-modal-close aria-label="Close">
                    <svg class="icon" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <form id="taskForm" method="POST" action="{{ route('tasks.store') }}"
                  data-store-url="{{ route('tasks.store') }}" novalidate>
                @csrf
                <input type="hidden" name="_method" value="PUT" id="taskMethod" disabled>
                <input type="hidden" name="_mode" value="{{ old('_mode', 'create') }}" id="taskMode">
                <input type="hidden" name="_edit_id" value="{{ old('_edit_id') }}" id="taskEditId">

                <div class="field">
                    <label class="label" for="taskTitle">Title</label>
                    <input class="input @error('title') is-invalid @enderror" id="taskTitle" type="text"
                           name="title" value="{{ old('title') }}" maxlength="120"
                           placeholder="Eg: Prepare weekly report" data-autofocus>
                    @error('title') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="taskDescription">Description <span class="text-muted">(optional)</span></label>
                    <textarea class="textarea @error('description') is-invalid @enderror" id="taskDescription"
                              name="description" maxlength="1000"
                              placeholder="Details, notes, links...">{{ old('description') }}</textarea>
                    @error('description') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="taskCategory">Category</label>
                    <select class="select @error('category_id') is-invalid @enderror" id="taskCategory" name="category_id">
                        <option value="">No category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @if ($categories->isEmpty())
                        <span class="hint">Categories illa. <a href="{{ route('categories.index') }}">Create one</a></span>
                    @endif
                    @error('category_id') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <span class="label">Priority</span>
                    <div class="segmented">
                        @foreach (\App\Models\Task::PRIORITIES as $value => $label)
                            <label class="p-{{ $value }}">
                                <input type="radio" name="priority" value="{{ $value }}"
                                       {{ old('priority', 'medium') === $value ? 'checked' : '' }}>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('priority') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field-row">
                    <div class="field">
                        <label class="label" for="taskStatus">Status</label>
                        <select class="select @error('status') is-invalid @enderror" id="taskStatus" name="status">
                            @foreach (\App\Models\Task::STATUSES as $value => $label)
                                <option value="{{ $value }}" {{ old('status', 'todo') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="taskDue">Due date</label>
                        <input class="input @error('due_date') is-invalid @enderror" id="taskDue" type="date"
                               name="due_date" value="{{ old('due_date') }}">
                        @error('due_date') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                    <button type="submit" class="btn btn-primary" id="taskSubmit">Create task</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete confirm modal --}}
    <div class="modal" id="deleteModal" aria-hidden="true">
        <div class="modal-backdrop" data-modal-close></div>

        <div class="modal-dialog sm" role="dialog" aria-modal="true" aria-labelledby="deleteTitle">
            <div class="modal-header">
                <h3 id="deleteTitle">Delete task?</h3>
            </div>

            <p>"<strong id="deleteName"></strong>" delete aagum. Idhai undo panna mudiyaadhu.</p>

            <form id="deleteForm" method="POST" action="#">
                @csrf
                @method('DELETE')
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, delete</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @if ($errors->any() && old('_mode'))
        <script>
            window.TaskFlow = window.TaskFlow || {};
            window.TaskFlow.reopenTask = {{ \Illuminate\Support\Js::from([
                'mode' => old('_mode'),
                'id'   => old('_edit_id'),
                'url'  => old('_mode') === 'edit' && old('_edit_id')
                            ? route('tasks.update', (int) old('_edit_id'))
                            : null,
            ]) }};
        </script>
    @endif
    <script src="{{ asset('js/tasks.js') }}" defer></script>
    <script src="{{ asset('js/tasks-filters.js') }}" defer></script>
        <script src="{{ asset('js/tasks-ajax.js') }}" defer></script>
@endpush