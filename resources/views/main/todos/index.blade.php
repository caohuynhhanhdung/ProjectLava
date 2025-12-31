@extends('layout.app')

@section('title', 'Todo')

@section('content')

<h3 class="mb-1 fw-bold">Todo</h3>
<p class="text-muted mb-4">Danh sách việc cần làm cá nhân</p>

<form method="GET" class="bg-white p-3 rounded-3 mb-4 d-flex gap-3">

    <input
        name="search"
        value="{{ request('search') }}"
        class="form-control"
        placeholder="🔍 Tìm việc cần làm...">

    <select name="priority" class="form-select" style="max-width:180px">
        <option value="">Tất cả ưu tiên</option>
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
    </select>

    <button class="btn btn-filter">Lọc</button>

    <a href="{{ route('todos.create') }}" class="btn btn-add-todo">
        <i class="bi bi-plus-lg"></i>
    </a>
</form>

@php
$statuses = [
'todo' => 'Todo',
'doing' => 'Doing',
'pending' => 'Pending',
'done' => 'Done'
];
@endphp

<div class="row g-4">

    @foreach ($statuses as $key => $label)
    <div class="col-md-3">
        <div class="todo-column {{ $key }} p-3 rounded-4 shadow-sm h-100">

            <h6 class="fw-bold text-center mb-3">{{ $label }}</h6>

            @forelse ($todos[$key] ?? [] as $todo)
            <div class="todo-item mb-2 p-2 rounded-3">

                <div class="d-flex align-items-start gap-2">

                    <div class="flex-grow-1">

                        {{-- TIÊU ĐỀ --}}
                        <div class="todo-title-wrapper">
                            <p class="todo-title fw-semibold">
                                {!! nl2br(e($todo->title)) !!}
                            </p>

                            <div class="todo-full">
                                {!! nl2br(e($todo->title)) !!}
                            </div>
                        </div>

                        {{-- META --}}
                        <div class="d-flex justify-content-between align-items-center mt-1">

                            <div class="d-flex gap-2 align-items-center">

                                {{-- PRIORITY FLAG --}}

                                <span class="priority-flag">
                                    <i class="bi bi-flag-fill
                                    @if($todo->priority=='high') text-danger
                                    @elseif($todo->priority=='medium') text-warning
                                    @else text-success
                                    @endif
                                    "></i>
                                </span>

                                {{-- DATE --}}
                                <span class="text-muted small">
                                    {{ $todo->due_at ? $todo->due_at->format('d/m/Y') : '-/-/-' }}
                                </span>
                            </div>

                            {{-- ACTION --}}
                            <div class="d-flex gap-1">
                                <a href="{{ route('todos.edit', $todo) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form method="POST"
                                    action="{{ route('todos.destroy', $todo) }}"
                                    onsubmit="return confirm('Xóa việc này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            @empty
            <p class="text-muted small text-center fst-italic">
                <i class="bi bi-check2-square"></i>
                Chưa có việc cần làm nào
            </p>
            @endforelse

        </div>
    </div>
    @endforeach

</div>

@endsection

@push('style-todo')
<style>
    /* NÚT LỌC + TẠO */
    .btn-filter {
        background-color: #9df0e5;
        border: none;
        color: #034d45;
    }

    .btn-filter:hover {
        background-color: #7fe5d8;
    }

    .btn-add-todo {
        background-color: #18bfb0;
        color: white;
        border: none;
        white-space: nowrap;
    }

    .btn-add-todo:hover {
        background-color: #14a89b;
        color: white;
    }


    /* MÀU CỘT */
    .todo-column.todo {
        background-color: #FFF1CB;
        border-left: 6px solid #f6c343;
    }

    .todo-column.doing {
        background-color: #C2E2FA;
        border-left: 6px solid #0d6efd;
    }

    .todo-column.pending {
        background-color: #FFBDBD;
        border-left: 6px solid #fd3b14ff;
    }

    .todo-column.done {
        background-color: #BADFDB;
        border-left: 6px solid #198754;
    }

    .todo-column {
        transition: all .2s ease;
    }

    .todo-column:hover {
        box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, .08);
        transform: translateY(-8px);
    }


    /* VIỆC LÀM */
    .todo-item {
        background: #f8f9fa;
    }

    .todo-item .flex-grow-1 {
        min-width: 0;
    }

    /* RÚT GỌN + HIỆN FULL TIÊU ĐỀ */
    .todo-title {
        display: -webkit-box;
        line-clamp: 1;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;

        overflow: hidden;
        text-overflow: ellipsis;
        font-size: small;

        line-height: 1.4;
        max-height: 1.4em;

        word-break: break-word;
    }

    .todo-title-wrapper {
        position: relative;
    }

    .todo-full {
        display: none;
        position: absolute;
        z-index: 99;
        background: #d2fff9ff;
        padding: 5px 5px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .1);
        max-width: 300px;
        font-size: 14px;
        line-height: 1.4;
    }

    .todo-title-wrapper:hover .todo-full {
        display: block;
        animation: fadeInUp .15s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(4px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* CỜ ƯU TIÊN */
    .priority-flag {
        background: white;
        padding: 2px 4px;
        border-radius: 100px;
        display: inline-flex;
        align-items: center;
    }
</style>
@endpush