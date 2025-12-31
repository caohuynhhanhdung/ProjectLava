@extends('layout.app')

@section('title', 'Dự án')

@section('content')

<h3 class="mb-1 fw-bold">Dự án</h3>
<p class="text-muted mb-4">Quản lý tất cả dự án cá nhân của bạn</p>

<!-- TOOLBAR -->
<form method="GET" class="bg-white p-3 rounded-3 mb-4 d-flex gap-3 align-items-center">

    <!-- Search -->
    <div class="flex-grow-1">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="form-control"
            placeholder="🔍 Tìm kiếm dự án...">
    </div>

    <!-- Status filter -->
    <select name="priority" class="form-select" style="max-width: 180px">
        <option value="all">Tất cả ưu tiên</option>
        <option value="low" @selected(request('priority')=='low' )>Low</option>
        <option value="medium" @selected(request('priority')=='medium' )>Medium</option>
        <option value="high" @selected(request('priority')=='high' )>High</option>
    </select>

    <select name="status" class="form-select" style="max-width: 200px">
        <option value="all">Tất cả trạng thái</option>
        <option value="todo" @selected(request('status')=='todo' )>Todo</option>
        <option value="doing" @selected(request('status')=='doing' )>Doing</option>
        <option value="pending" @selected(request('status')=='pending' )>Pending</option>
        <option value="done" @selected(request('status')=='done' )>Done</option>
    </select>

    <button class="btn btn-filter">
        Lọc
    </button>


    <a href="{{ route('projects.create') }}" class="btn btn-add-project d-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i>
        <span class="d-none d-md-inline">Dự án mới</span>
    </a>


</form>

<!-- PROJECT LIST -->
<div class="row g-3 mb-5">
    @forelse ($projects as $project)

    @php
    $totalTasks = $project->tasks->count();
    $doneTasks = $project->tasks->where('status', 'done')->count();
    $progress = $totalTasks > 0
    ? round(($doneTasks / $totalTasks) * 100)
    : 0;
    @endphp

    <div class="col-12 col-md-6 col-lg-3">
        <div class="project-card status-{{ $project->status }} p-3 rounded-4 shadow-sm h-100">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-bold mb-0">{{ $project->name }}</h5>

                <span class="badge
                        @if($project->status=='doing') bg-primary
                        @elseif($project->status=='done') bg-success
                        @elseif($project->status=='pending') bg-danger
                        @else bg-warning
                        @endif
                    ">
                    {{ ucfirst($project->status) }}
                </span>
            </div>

            <p class="project-desc text-muted small">
                {{ $project->description ? $project->description
                    : 'Đây là phần mô tả dự án...' }}
            </p>


            <!-- Progress -->
            <div class="mb-2">
                <div class="d-flex justify-content-between small mb-1">
                    <span class="fw-semibold">Tiến độ</span>
                    <span class="text-muted">
                        {{ $doneTasks }}/{{ $totalTasks }} task • {{ $progress }}%
                    </span>
                </div>

                <div class="progress" style="height: 6px;">
                    <div
                        class="progress-bar
                            @if($progress == 100) bg-success
                            @elseif($progress >= 50) bg-primary
                            @else bg-warning
                            @endif
                        "
                        style="width: {{ $progress }}%"> <!--cảnh báo của CSS, chạy vẫn ổn-->
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center small">

                <span class="priority-pill">
                    <i class="bi bi-flag-fill
                        @if($project->priority=='high') text-danger
                        @elseif($project->priority=='medium') text-warning
                        @else text-success
                        @endif
                    "></i>

                    <span class="ms-1 fw-semibold">
                        {{ ucfirst($project->priority) }}
                    </span>
                </span>

                <span class="text-muted">
                    <i class="bi bi-calendar"></i>
                    {{ $project->due_at ? $project->due_at->format('d/m/Y') : '-/-/-' }}
                </span>

            </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">

                <!-- Xem chi tiết dự án -->
                <button
                    class="btn btn-sm btn-outline-dark"
                    data-bs-toggle="collapse"
                    data-bs-target="#tasks-project-{{ $project->id }}">
                    <i class="bi bi-list-task"></i> Chi tiết
                </button>

                <!-- Chỉnh sửa -->
                <a href="{{ route('projects.edit', $project) }}"
                    class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil-fill"></i>
                </a>

                <!-- Xóa dự án và các công việc liên quan-->
                <form method="POST"
                    action="{{ route('projects.destroy', $project->id) }}"
                    class="d-inline"
                    onsubmit="return confirm('Xóa dự án sẽ xóa toàn bộ công việc liên quan. Bạn chắc chắn?')">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>

            </div>

        </div>
    </div>

    <div class="collapse mt-3" id="tasks-project-{{ $project->id }}">
        <div class="card border-1 shadow-sm my-2">

            <!--CHI TIẾT NỘI DUNG-->
            <div class="card-body p-3 ">

                <div class="d-flex justify-content-between align-items-center mb-2 ">
                    <strong>Nội dung dự án</strong>
                </div>

                @if ($project->description)
                <div class="text-muted">
                    {{ $project->description }}
                </div>
                @else
                <div class="text-muted fst-italic">
                    Chưa có phần mô tả
                </div>
                @endif
            </div>

            <hr>

            <!--DANH SÁCH CÔNG VIỆC-->
            <div class="card-body p-3">

                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong>Danh sách công việc</strong>

                    <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}"
                        class="btn btn-sm btn-outline-dark">
                        <i class="bi bi-plus"></i>
                        Công việc mới
                    </a>
                </div>

                <!-- Task list -->
                @if ($project->tasks->count())
                <ul class="list-group list-group-flush">

                    @foreach ($project->tasks as $task)
                    <li class="list-group-item d-flex justify-content-between align-items-start">

                        <div>
                            <div class="fw-semibold">
                                {{ $task->title }}
                            </div>

                            <small class="text-muted">
                                {{ $task->due_at ? $task->due_at->format('d/m/Y') : '-/-/-' }}
                            </small>
                        </div>

                        <span class="badge 
                                @if($task->status=='doing') bg-primary
                                @elseif($task->status=='done') bg-success
                                @elseif($task->status=='pending') bg-danger
                                @else bg-warning
                                @endif
                            ">
                            {{ ucfirst($task->status) }}
                        </span>
                    </li>
                    @endforeach

                </ul>
                @else
                <div class="text-muted fst-italic">
                    Chưa có công việc nào
                </div>
                @endif

            </div>
        </div>

    </div>

    @empty
    <div class="text-muted text-center py-5">
        <i class="bi bi-folder fs-1 d-block mb-2"></i>
        Chưa có dự án nào
    </div>
    @endforelse
</div>

@endsection

@push('style-project')
<style>
    .btn-filter {
        background-color: #9df0e5;
        border: none;
        color: #034d45;
    }

    .btn-filter:hover {
        background-color: #7fe5d8;
    }

    .btn-add-project {
        background-color: #18bfb0;
        color: white;
        border: none;
        white-space: nowrap;
    }

    .btn-add-project:hover {
        background-color: #14a89b;
        color: white;
    }

    .project-card {
        transition: all .2s ease;
    }

    .project-card:hover {
        filter: brightness(0.95);
        box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, .08);
        transform: translateY(-8px);
    }

    .progress {
        background-color: white;
    }

    /* Quy định mô tả 1 hàng*/
    .project-desc {
        display: -webkit-box;
        line-clamp: 1;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Khung trắng cho độ ưu tiên*/
    .priority-pill {
        background: white;
        padding: 4px 8px;
        border-radius: 100px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }

    /* Màu theo trạng thái */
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
</style>
@endpush