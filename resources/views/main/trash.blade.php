@extends('layout.app')

@section('title', 'Thùng rác')

@section('content')

<h3 class="mb-1 fw-bold">Thùng rác</h3>
<p class="text-muted mb-4">Xóa vĩnh viễn sau 30 ngày</p>


<!-- PROJECT TRASH -->
<div class="mb-5">
    <h6 class="fw-semibold mb-2">Dự án đã xóa</h6>

    @if ($projects->count())
    <ul class="list-group">
        @foreach ($projects as $project)
        <li class="list-group-item d-flex justify-content-between">
            <span>{{ $project->name }}</span>

            <form method="POST"
                action="{{ route('trash.projects.restore', $project->id) }}">
                @csrf
                <button class="btn btn-sm btn-set">
                    Khôi phục
                </button>
            </form>
        </li>
        @endforeach
    </ul>
    @else
    <em class="text-muted">Không có dự án nào</em>
    @endif
</div>

<!-- TASK TRASH -->
<div>
    <h6 class="fw-semibold mb-2">Công việc đã xóa</h6>

    @if ($tasks->count())
    <ul class="list-group">
        @foreach ($tasks as $task)
        <li class="list-group-item d-flex justify-content-between">
            <span>
                {{ $task->title }}
                <small class="text-muted">
                    ({{ $task->project->name }})
                </small>
            </span>

            <form method="POST"
                action="{{ route('trash.tasks.restore', $task->id) }}">
                @csrf
                <button class="btn btn-sm btn-set">
                    Khôi phục
                </button>
            </form>
        </li>
        @endforeach
    </ul>
    @else
    <em class="text-muted">Không có công việc nào</em>
    @endif
</div>

@endsection

@push('style-set')
<style>
    .btn-set {
        background: transparent;
        color: #18bfb0;
        border: 1px solid #18bfb0;
        border-radius: 5px;
        font-weight: 500;
    }

    .btn-set:hover {
        background: #18bfb0;
        color: white;
        font-style: normal;
        font-weight: 500;
    }
</style>
@endpush