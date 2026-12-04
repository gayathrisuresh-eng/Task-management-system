@extends('layouts.app')

@section('title', 'Board')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/tasks.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/board.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1>Board</h1>
            <p>Cards-ah drag panni status maathunga.</p>
        </div>

        <div class="board-tools">
            <form method="GET" action="{{ route('board.index') }}" id="boardFilter">
                <select class="select" name="category" data-autosubmit aria-label="Category">
                    <option value="">All categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) $category === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                    <option value="none" {{ $category === 'none' ? 'selected' : '' }}>No category</option>
                </select>
            </form>
            <a href="{{ route('tasks.index') }}#new" class="btn btn-primary">+ New task</a>
        </div>
    </div>

    <div class="board" id="board">
        @foreach ($columns as $status => $col)
            <section class="board-col col-{{ $status }}" data-status="{{ $status }}" aria-label="{{ $col['label'] }}">
                <header class="board-col-head">
                    <h3>{{ $col['label'] }} <span class="count" data-col-count>{{ $col['total'] }}</span></h3>
                    <a href="{{ route('tasks.index') }}#new-{{ $status }}" class="icon-btn sm" aria-label="Add task to {{ $col['label'] }}">
                        <svg class="icon" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    </a>
                </header>

                <div class="board-list" data-total="{{ $col['total'] }}">
                    @foreach ($col['tasks'] as $task)
                        @include('board._card', ['task' => $task])
                    @endforeach
                    <p class="board-empty" {{ $col['tasks']->isEmpty() ? '' : 'hidden' }}>Drop tasks here</p>
                </div>

                @if ($col['total'] > $col['tasks']->count())
                    <a class="board-more" href="{{ route('tasks.index', ['status' => $status]) }}">
                        +{{ $col['total'] - $col['tasks']->count() }} more in My Tasks
                    </a>
                @endif
            </section>
        @endforeach
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/board.js') }}" defer></script>
@endpush