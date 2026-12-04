@php $color = str_replace('badge-', '', $task->priorityBadge()); @endphp

<article class="board-card {{ $task->status === 'done' ? 'is-done' : '' }}"
         draggable="true"
         data-id="{{ $task->id }}"
         data-url="{{ route('tasks.status', $task) }}"
         style="--prio: var(--{{ $color }})">

    <div class="bc-top">
        @if ($task->category)
            <span class="cat-chip" style="--cat: {{ $task->category->color }}">{{ $task->category->name }}</span>
        @else
            <span class="no-category">No category</span>
        @endif
        <span class="bc-prio">{{ \App\Models\Task::PRIORITIES[$task->priority] ?? $task->priority }}</span>
    </div>

    <h4 class="bc-title">{{ $task->title }}</h4>

    @if ($task->description)
        <p class="bc-desc">{{ \Illuminate\Support\Str::limit($task->description, 70) }}</p>
    @endif

    <div class="bc-foot">
        @if ($task->due_date)
            <span class="due {{ $task->isOverdue() ? 'overdue' : '' }}" data-due>
                <svg class="icon" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                {{ $task->dueLabel() }}
            </span>
        @else
            <span></span>
        @endif

        <select class="move-select" aria-label="Move task to another column">
            <option value="">Move to...</option>
            @foreach (\App\Models\Task::STATUSES as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>
</article>