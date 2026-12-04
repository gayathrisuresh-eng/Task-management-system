@extends('layouts.app')

@section('title', 'Categories')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/categories.css') }}">
@endpush

@section('content')
    @php
        $palette = ['#B8893B', '#3B6FD4', '#1F9D74', '#D64550', '#8B5CF6', '#0EA5A4', '#E0803A', '#64748B'];
    @endphp

    <div class="page-header">
        <div>
            <h1>Categories</h1>
            <p>Unga tasks-ah group panna. Ovvoru category-kum own color.</p>
        </div>
        <button type="button" class="btn btn-primary" data-category-create>+ New category</button>
    </div>

    @if ($categories->isEmpty())
        <div class="card empty-state">
            <div class="empty-icon">&#127991;&#65039;</div>
            <h3>Innum categories illa</h3>
            <p>Work, Personal, Study maadhiri categories create panni tasks-ah organize pannunga.</p>
            <button type="button" class="btn btn-gold" data-category-create>Create first category</button>
        </div>
    @else
        <div class="category-grid">
            @foreach ($categories as $category)
                <article class="category-card" style="--cat: {{ $category->color }}">
                    <div class="category-top">
                        <span class="category-dot"></span>
                        <h3 title="{{ $category->name }}">{{ $category->name }}</h3>
                    </div>
                    <p class="category-meta">
    {{ $category->tasks_count }} {{ $category->tasks_count === 1 ? 'task' : 'tasks' }}
    &middot; Created {{ $category->created_at->format('d M Y') }}
</p>

                    <div class="category-actions">
                        <button type="button" class="btn btn-ghost btn-sm"
                                data-category-edit
                                data-id="{{ $category->id }}"
                                data-url="{{ route('categories.update', $category) }}"
                                data-name="{{ $category->name }}"
                                data-color="{{ $category->color }}">Edit</button>

                        <button type="button" class="btn btn-danger btn-sm"
                                data-category-delete
                                data-url="{{ route('categories.destroy', $category) }}"
                                data-name="{{ $category->name }}">Delete</button>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{-- Create / Edit modal --}}
    <div class="modal" id="categoryModal" aria-hidden="true">
        <div class="modal-backdrop" data-modal-close></div>

        <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="categoryModalTitle">
            <div class="modal-header">
                <h3 id="categoryModalTitle">New category</h3>
                <button type="button" class="icon-btn" data-modal-close aria-label="Close">
                    <svg class="icon" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <form id="categoryForm" method="POST" action="{{ route('categories.store') }}"
                  data-store-url="{{ route('categories.store') }}" novalidate>
                @csrf
                <input type="hidden" name="_method" value="PUT" id="categoryMethod" disabled>
                <input type="hidden" name="_mode" value="{{ old('_mode', 'create') }}" id="categoryMode">
                <input type="hidden" name="_edit_id" value="{{ old('_edit_id') }}" id="categoryEditId">

                <div class="field">
                    <label class="label" for="categoryName">Name</label>
                    <input class="input @error('name') is-invalid @enderror" id="categoryName" type="text"
                           name="name" value="{{ old('name') }}" maxlength="40"
                           placeholder="Eg: Work, Fitness, Study" data-autofocus>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <span class="label">Color</span>
                    <div class="color-options">
                        @foreach ($palette as $hex)
                            <label class="color-option" style="--c: {{ $hex }}">
                                <input type="radio" name="color" value="{{ $hex }}"
                                       {{ old('color', $palette[0]) === $hex ? 'checked' : '' }}>
                                <span></span>
                            </label>
                        @endforeach
                    </div>
                    @error('color') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <span class="label">Preview</span>
                    <div><span class="cat-chip" id="catChip" style="--cat: {{ old('color', $palette[0]) }}"><span id="catChipName">Category name</span></span></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                    <button type="submit" class="btn btn-primary" id="categorySubmit">Create category</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete confirm modal --}}
    <div class="modal" id="deleteModal" aria-hidden="true">
        <div class="modal-backdrop" data-modal-close></div>

        <div class="modal-dialog sm" role="dialog" aria-modal="true" aria-labelledby="deleteTitle">
            <div class="modal-header">
                <h3 id="deleteTitle">Delete category?</h3>
            </div>

            <p><strong id="deleteName"></strong> category delete aagum. Indha category-la irukkura tasks **delete aagaadhu**, aana "No category" nu maarum.</p>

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
            window.TaskFlow.reopenCategory = {{ \Illuminate\Support\Js::from([
                'mode' => old('_mode'),
                'id'   => old('_edit_id'),
                'url'  => old('_mode') === 'edit' && old('_edit_id')
                            ? route('categories.update', (int) old('_edit_id'))
                            : null,
            ]) }};
        </script>
    @endif
    <script src="{{ asset('js/categories.js') }}" defer></script>
@endpush