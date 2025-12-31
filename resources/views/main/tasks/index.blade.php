@extends('layout.app')

@section('title', 'Công việc')

@section('content')

<h3 class="mb-1 fw-bold">Công việc</h3>
<p class="text-muted mb-4">Quản lý công việc theo từng dự án</p>

<!-- TOOLBAR -->
<form method="GET" class="bg-white p-3 rounded-3 mb-4 d-flex gap-3 align-items-center">

    <!-- Search -->
    <div class="flex-grow-1">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="form-control"
            placeholder="🔍 Tìm kiếm công việc...">
    </div>

    <!-- Priority -->
    <select name="priority" class="form-select" style="max-width: 160px">
        <option value="all">Mức độ</option>
        <option value="low" @selected(request('priority')=='low' )>Low</option>
        <option value="medium" @selected(request('priority')=='medium' )>Medium</option>
        <option value="high" @selected(request('priority')=='high' )>High</option>
    </select>

    <!-- Status -->
    <select name="status" class="form-select" style="max-width: 180px">
        <option value="all">Trạng thái</option>
        <option value="todo">Todo</option>
        <option value="doing">Doing</option>
        <option value="pending">Pending</option>
        <option value="done">Done</option>
    </select>

    <button class="btn btn-filter">Lọc</button>

    <a href="{{ route('tasks.create') }}" class="btn btn-add-task d-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i>
        <span class="d-none d-md-inline">Công việc mới</span>
    </a>

</form>

<!-- TASK LIST BY PROJECT -->
@forelse ($projects as $project)

<div class="project-card status-{{ $project->status }} rounded-4 p-3 mb-4 shadow-sm">
    <h6 class="fw-bold mb-3">{{ $project->name }}</h6>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-header">
                <tr>
                    <th style="width:50px">STT</th>
                    <th>Công việc</th>
                    <th style="width:120px">Mức độ</th>
                    <th style="width:130px">Trạng thái</th>
                    <th style="width:130px">Deadline</th>
                    <th style="width:110px">Thao tác</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($project->tasks as $index => $task)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        <div class="fw-semibold">{{ $task->title }}</div>

                        <div class="task-desc-wrapper">
                            <p class="task-desc text-muted small">
                                {!! nl2br(e($task->description ?? 'Chưa có mô tả')) !!}
                            </p>
                        </div>
                    </td>

                    <td>
                        <span class="badge bg-light
                                @if($task->priority=='high') text-danger
                                @elseif($task->priority=='medium') text-warning
                                @else text-success
                                @endif
                            ">
                            {{ ucfirst($task->priority) }}
                        </span>
                    </td>

                    <td>
                        <span class="badge
                                @if($task->status=='doing') bg-primary
                                @elseif($task->status=='done') bg-success
                                @elseif($task->status=='pending') bg-danger
                                @else bg-warning
                                @endif">
                            {{ ucfirst($task->status) }}
                        </span>
                    </td>

                    <td>
                        {{ $task->due_at ? $task->due_at->format('d/m/Y') : '-/-/-' }}
                    </td>

                    <!-- Thao tác -->
                    <td>
                        <div class="d-flex gap-2 align-items-center h-100">
                            <button
                                class="btn btn-sm btn-outline-dark"
                                data-bs-toggle="collapse"
                                data-bs-target="#task-detail-{{ $task->id }}">
                                <i class="bi bi-eye"></i>
                            </button>

                            <a href="{{ route('tasks.edit', $task->id) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form method="POST"
                                action="{{ route('tasks.destroy', $task->id) }}"
                                onsubmit="return confirm('Bạn có chắc muốn xóa công việc này?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>

                <tr class="collapse bg-light" id="task-detail-{{ $task->id }}">
                    <td colspan="6">
                        <div class="card border-1 shadow-sm my-2">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>Nội dung công việc</strong>

                                    <span class="badge
                                        @if($task->status=='doing') bg-primary
                                        @elseif($task->status=='done') bg-success
                                        @elseif($task->status=='pending') bg-danger
                                        @else bg-warning
                                        @endif
                                    ">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                </div>

                                <p class="mb-2 small">
                                    {!! nl2br(e($task->description ?? 'Chưa có mô tả')) !!}
                                </p>

                            </div>
                        </div>
                    </td>
                </tr>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-muted text-center">
                        Chưa có công việc
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@empty
<div class="text-muted text-center py-5">
    <i class="bi bi-briefcase fs-1 d-block mb-2"></i>
    Chưa có công việc nào
</div>
@endforelse

@endsection

@push('style-task')
<style>
    /* NÚT LỌC + TẠO MỚI */
    .btn-filter {
        background-color: #9df0e5;
        border: none;
        color: #034d45;
    }

    .btn-filter:hover {
        background-color: #7fe5d8;
    }

    .btn-add-task {
        background-color: #18bfb0;
        color: white;
        border: none;
    }

    .btn-add-task:hover {
        background-color: #14a89b;
        color: white;
    }

    /* RÚT GỌN TIÊU ĐỀ */
    .task-desc {
        display: -webkit-box;
        line-clamp: 1;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.4;
        max-height: 1.4em;
        word-break: break-word;
    }

    /* DANH SÁCH + MÀU THEO DỰ ÁN */
    .project-card {
        transition: all .2s ease;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08);
    }

    .project-card:hover {
        transform: scale(1.02);
        filter: brightness(1);
    }

    .status-todo {
        background-color: #FFF1CB;
    }

    .status-doing {
        background-color: #C2E2FA;
    }

    .status-pending {
        background-color: #FFBDBD;
    }

    .status-done {
        background-color: #BADFDB;
    }

    /* MÀU BẢNG CHI TIẾT */
    .table-header {
        --bs-table-color: #282828;
        font-weight: 600;
    }

    .status-todo .table-header {
        --bs-table-bg: #f6c343;
    }

    .status-doing .table-header {
        --bs-table-bg: #4aa3df;
    }

    .status-pending .table-header {
        --bs-table-bg: #f95263ff;
    }

    .status-done .table-header {
        --bs-table-bg: #39c181ff;
    }

    .table-header th:first-child {
        border-top-left-radius: 12px;
    }

    .table-header th:last-child {
        border-top-right-radius: 12px;
    }
</style>
@endpush