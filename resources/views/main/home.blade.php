@extends('layout.app')

@section('title', 'Trang chủ')

@section('content')
<div class="container-fluid">

    {{-- CHÀO --}}
    <div class="mb-4">
        <h4 class="fs-3 fw-bold">
            Xin chào {{ Auth::user()->name }} ✨
        </h4>
        <p class="text-muted mb-0">Đây là những điều tuyệt vời bạn đang có </p>
    </div>

    {{-- STATS TỔNG QUAN --}}
    <div class="row g-3 mb-5">

        <div class="col-6 col-md-3">
            <div class="stat-card bg-project">
                <div class="fs-3 fw-bold">{{ $projectCount }}</div>
                <div class="small fw-semibold">Dự án</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="stat-card bg-task">
                <div class="fs-3 fw-bold">{{ $taskCount }}</div>
                <div class="small fw-semibold">Công việc</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="stat-card bg-todo">
                <div class="fs-3 fw-bold">{{ $todoCount }}</div>
                <div class="small fw-semibold">To-do</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="stat-card bg-idea">
                <div class="fs-3 fw-bold">{{ $ideaCount }}</div>
                <div class="small fw-semibold">Ý tưởng</div>
            </div>
        </div>

    </div>

    {{-- NỘI DUNG CHÍNH --}}
    <div class="row g-4 mb-5">

        {{-- DỰ ÁN GẦN ĐÂY --}}
        <div class="col-lg-4">
            <div class="home-card h-100">
                <div class="d-flex justify-content-between mb-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-folder"></i> Dự án gần đây
                    </h6>
                    <a href="{{ route('projects.index') }}" class="small text-decoration-none">
                        Xem tất cả <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse($recentProjects as $project)
                    @php
                    $total = $project->tasks->count();
                    $done = $project->tasks->where('status','done')->count();
                    $progress = $total ? round($done/$total*100) : 0;
                    @endphp

                    <div class="mini-project-card card-{{ $project->status }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="mini-title">{{ $project->name }}</strong>
                            <span class="status-dot status-{{ $project->status }}"
                                title="{{ ucfirst($project->status) }}"></span>
                        </div>

                        <p class="text-muted small project-desc mb-1">
                            {{ $project->description ?? 'Chưa có mô tả' }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center small">
                            <i class="bi bi-flag-fill
                                    @if($project->priority=='high') text-danger
                                    @elseif($project->priority=='medium') text-warning
                                    @else text-success
                                    @endif"
                                title="{{ ucfirst($project->priority) }}">
                            </i>

                            <span>
                                {{ $project->due_at ? $project->due_at->format('d/m/Y') : '-/-/-' }} • {{ $progress }}%
                            </span>
                        </div>

                        <div class="progress" style="height:6px">
                            <div class="progress-bar"
                                style="width: {{ $progress }}%"></div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted fst-italic">Chưa có dự án</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- CÔNG VIỆC GẦN ĐÂY --}}
        <div class="col-lg-4">
            <div class="home-card h-100">
                <div class="d-flex justify-content-between mb-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-briefcase"></i> Công việc mới nhất
                    </h6>
                    <a href="{{ route('tasks.index') }}" class="small text-decoration-none">
                        Xem tất cả <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse($recentTasks as $task)
                    <div class="mini-task-card card-{{ $task->status }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="mini-title">{{ $task->title }}</strong>
                            <span class="status-dot status-{{ $task->status }}"
                                title="{{ ucfirst($task->status) }}"></span>
                        </div>

                        <div class="text-muted small">
                            {{ $task->project->name ?? '—' }}
                        </div>

                        <div class="d-flex justify-content-between align-items-center small mt-1">
                            <i class="bi bi-flag-fill
                                    @if($task->priority=='high') text-danger
                                    @elseif($task->priority=='medium') text-warning
                                    @else text-success
                                    @endif"
                                title="{{ ucfirst($task->priority) }}">
                            </i>

                            <span>
                                {{ $task->due_at ? $task->due_at->format('d/m/Y') : '-/-/-' }}
                        </div>
                    </div>
                    @empty
                    <p class="text-muted fst-italic">Chưa có công việc</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- TODO + IDEA --}}
        <div class="col-lg-4 d-flex flex-column gap-4">

            <div class="home-card">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-check2-square"></i> Top 3 to-do
                </h6>

                @forelse($recentTodos as $todo)
                <div class="todo-item d-flex justify-content-between align-items-center mb-2 small">
                    <span class="mini-title">- {{ $todo->title }}</span>
                    <span class="status-dot status-{{ $todo->status }}"
                        title="{{ ucfirst($todo->status) }}"></span>
                </div>
                @empty
                <p class="text-muted">Chưa có việc cần làm</p>
                @endforelse
            </div>

            <div class="home-card">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-lightbulb"></i> Top 3 ý tưởng
                </h6>

                @forelse($recentIdeas as $idea)
                <div class="idea-item d-flex justify-content-between align-items-center mb-2 small">
                    <span class="mini-title">- {{ $idea->title }}</span>
                    <span class="idea-dot idea-{{ $idea->status }}"
                        title="{{ ucfirst($idea->status) }}"></span>
                </div>
                @empty
                <p class="text-muted">Chưa có ý tưởng</p>
                @endforelse
            </div>

        </div>
    </div>

    {{-- ĐÃ HOÀN THÀNH --}}
    <div class="row mt-5">
        <div class="col-12">
            <div class="home-card">

                <h6 class="fw-bold mb-3">
                    <i class="bi bi-graph-up"></i>
                    Hoàn thành & Tiến độ
                </h6>

                <div class="row g-3">

                    {{-- PROJECT --}}
                    <div class="col-12 col-md-4">
                        <div class="completed-mini-card bg-project">

                            <div class="fs-4 fw-bold">
                                {{ $completedProjects }} / {{ $projectCount }}
                            </div>

                            <div class="small text-muted mb-1">
                                Dự án đã xong
                            </div>

                            <div class="progress" style="height:6px">
                                <div class="progress-bar"
                                    style="background-color: #7d6ae8ff ; width: {{ $projectProgress }}%"></div>
                            </div>

                        </div>
                    </div>

                    {{-- TASK --}}
                    <div class="col-12 col-md-4">
                        <div class="completed-mini-card bg-task">

                            <div class="fs-4 fw-bold">
                                {{ $completedTasks }} / {{ $taskCount }}
                            </div>

                            <div class="small text-muted mb-1">
                                Công việc đã làm
                            </div>

                            <div class="progress" style="height:6px">
                                <div class="progress-bar bg-primary"
                                    style="width: {{ $taskProgress }}%"></div>
                            </div>

                        </div>
                    </div>

                    {{-- TODO --}}
                    <div class="col-12 col-md-4">
                        <div class="completed-mini-card bg-todo">

                            <div class="fs-4 fw-bold">
                                {{ $completedTodos }} / {{ $todoCount }}
                            </div>

                            <div class="small text-muted mb-1">
                                To-do đã thực hiện
                            </div>

                            <div class="progress" style="height:6px">
                                <div class="progress-bar bg-warning"
                                    style="width: {{ $todoProgress }}%"></div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>


</div>
@endsection

@push('style-home')
<style>
    /* CARD CHÍNH */
    .home-card {
        background: #fff;
        border-radius: 16px;
        padding: 14px;
        font-size: 0.88rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .06);
        transition: .2s;
    }

    .mini-project-card,
    .mini-task-card {
        background: #fff;
        border-radius: 16px;
        padding: 14px;
        font-size: 0.88rem;
        transition: .2s;
    }

    .mini-title {
        display: -webkit-box;
        line-clamp: 2;
        -webkit-line-clamp: 2;
        /* max 2 lines */
        -webkit-box-orient: vertical;
        overflow: hidden;
        max-width: calc(100% - 18px);
        /* space for dot */
        line-height: 1.3;
    }


    /* CARD ĐẾM */
    .stat-card {
        padding: 14px;
        border-radius: 16px;
        text-align: center;
        font-weight: 600;
        transition: .2s;
    }

    /* BG CARD ĐẾM */
    .bg-project {
        background: #DAD2FF;
    }

    .bg-task {
        background: #C2E2FA;
    }

    .bg-todo {
        background: #FFF1CB;
    }

    .bg-idea {
        background: #FFD6E8;
    }

    .bg-complete {
        background: #DFF5EA;
    }

    /* MÀU TRẠNG THÁI */
    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }

    .status-todo {
        background: #f6c343;
    }

    .status-doing {
        background: #4aa3df;
    }

    .status-pending {
        background: #f95263;
    }

    .status-done {
        background: #39c181;
    }

    /* TODO + IDEA */
    .todo-item,
    .idea-item {
        padding: 6px 0;
        box-shadow: 0 0.5rem 1rem transparent;
        border-bottom: 3px solid transparent;
        border-radius: 6px;
        transition: .2s;
    }

    .todo-item:hover,
    .idea-item:hover {
        border-bottom: 3px solid rgba(163, 233, 222, 1);
        box-shadow: 0 0.5rem 1rem rgba(31, 59, 55, 0.06);
        transform: translateY(-2px);
    }

    /* TRẠNG THÁI IDEA */
    .idea-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }

    .idea-dot.idea-draft {
        background: #76827dff;
    }

    .idea-dot.idea-converted {
        background: #46b5ffff
    }

    /* CARD DỰ ÁN / CÔNG VIỆC */
    .mini-project-card,
    .mini-task-card {
        border: 2px solid transparent;
    }

    .mini-project-card:hover,
    .mini-task-card:hover {
        box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
    }

    .mini-project-card.card-todo,
    .mini-task-card.card-todo {
        border-color: #FFF1CB;
    }

    .mini-project-card.card-doing,
    .mini-task-card.card-doing {
        border-color: #C2E2FA;
    }

    .mini-project-card.card-pending,
    .mini-task-card.card-pending {
        border-color: #FFBDBD;
    }

    .mini-project-card.card-done,
    .mini-task-card.card-done {
        border-color: #9ad3cd;
    }

    .progress-bar {
        background-color: #18bfb0;
    }

    /* MÔ TẢ */
    .project-desc {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* CARD HOÀN THÀNH */
    .completed-mini-card {
        border-radius: 14px;
        padding: 16px;
        text-align: center;
        font-weight: 600;
        transition: .2s;
    }

    .completed-mini-card:hover,
    .stat-card:hover {
        transform: translateY(-4px);
    }
</style>
@endpush