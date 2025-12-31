@extends('layout.app')

@section('title', 'Cập nhật công việc')

@section('content')

<h4 class="mb-4 fw-bold">Cập nhật công việc</h4>

<form method="POST"
    action="{{ route('tasks.update', $task->id) }}"
    class="bg-white p-4 rounded-4 shadow-sm">

    @csrf
    @method('PUT')

    <!-- Dự án -->
    <div class="mb-3">
        <label class="form-label fw-semibold">Thuộc dự án</label>
        <select name="project_id" class="form-select" required>
            @foreach ($projects as $project)
            <option value="{{ $project->id }}"
                @selected(old('project_id', $task->project_id) == $project->id)>
                {{ $project->name }}
            </option>
            @endforeach
        </select>
    </div>

    <!-- Tên công việc -->
    <div class="mb-3">
        <label class="form-label fw-semibold">Tên công việc</label>
        <input
            name="title"
            class="form-control"
            value="{{ old('title', $task->title) }}"
            required>
    </div>

    <!-- Mô tả -->
    <div class="mb-4">
        <label class="form-label fw-semibold">Mô tả</label>
        <textarea
            name="description"
            rows="3"
            class="form-control">{{ old('description', $task->description) }}</textarea>
    </div>

    <div class="row mb-4">

        <!-- Deadline -->
        <div class="col-md-4 mb-3 mb-md-0">
            <label class="form-label fw-semibold">Deadline</label>
            <input
                type="datetime-local"
                name="due_at"
                class="form-control"
                value="{{ old('due_at', optional($task->due_at)->format('Y-m-d\TH:i')) }}">
        </div>

        <!-- Trạng thái -->
        <div class="col-md-4 mb-3 mb-md-0">
            <label class="form-label fw-semibold">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="todo" @selected(old('status', $task->status) == 'todo')>
                    🟡 Todo
                </option>
                <option value="doing" @selected(old('status', $task->status) == 'doing')>
                    🔵 Doing
                </option>
                <option value="pending" @selected(old('status', $task->status) == 'pending')>
                    🟠 Pending
                </option>
                <option value="done" @selected(old('status', $task->status) == 'done')>
                    🟢 Done
                </option>
            </select>
        </div>

        <!-- Ưu tiên -->
        <div class="col-md-4">
            <label class="form-label fw-semibold">Ưu tiên</label>
            <select name="priority" class="form-select">
                <option value="low" @selected(old('priority', $task->priority) == 'low')>
                    Low
                </option>
                <option value="medium" @selected(old('priority', $task->priority) == 'medium')>
                    Medium
                </option>
                <option value="high" @selected(old('priority', $task->priority) == 'high')>
                    High
                </option>
            </select>
        </div>

    </div>

    <!-- Action -->
    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
            Hủy
        </a>
        <button class="btn btn-primary px-4">
            <i class="bi bi-save"></i> Lưu thay đổi
        </button>
    </div>

</form>

@endsection