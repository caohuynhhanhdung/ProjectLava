@extends('layout.app')

@section('title', 'Chỉnh sửa dự án')

@section('content')
<h4 class="mb-4 fw-bold">Chỉnh sửa dự án</h4>

<form method="POST"
    action="{{ route('projects.update', $project->id) }}"
    class="bg-white p-4 rounded-4 shadow-sm">

    @csrf
    @method('PUT')

    <!-- Tên dự án -->
    <div class="mb-3">
        <label class="form-label fw-semibold">Tên dự án</label>
        <input
            name="name"
            class="form-control"
            value="{{ old('name', $project->name) }}"
            required>
    </div>

    <!-- Mô tả -->
    <div class="mb-4">
        <label class="form-label fw-semibold">Mô tả</label>
        <textarea
            name="description"
            rows="3"
            class="form-control">{{ old('description', $project->description) }}</textarea>
    </div>

    <!-- Deadline - Status - Priority -->
    <div class="row mb-4">

        <!-- Deadline -->
        <div class="col-md-4 mb-3 mb-md-0">
            <label class="form-label fw-semibold">Deadline</label>
            <input
                type="datetime-local"
                name="due_at"
                class="form-control"
                value="{{ old('due_at', optional($project->due_at)->format('Y-m-d\TH:i')) }}">
        </div>

        <!-- Trạng thái -->
        <div class="col-md-4 mb-3 mb-md-0">
            <label class="form-label fw-semibold">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="todo" @selected(old('status', $project->status) == 'todo')>
                    🟡 Todo
                </option>
                <option value="doing" @selected(old('status', $project->status) == 'doing')>
                    🔵 Doing
                </option>
                <option value="pending" @selected(old('status', $project->status) == 'pending')>
                    🟠 Pending
                </option>
                <option value="done" @selected(old('status', $project->status) == 'done')>
                    🟢 Done
                </option>
            </select>
        </div>

        <!-- Ưu tiên -->
        <div class="col-md-4">
            <label class="form-label fw-semibold">Ưu tiên</label>
            <select name="priority" class="form-select">
                <option value="low" @selected(old('priority', $project->priority) == 'low')>
                    Low
                </option>
                <option value="medium" @selected(old('priority', $project->priority) == 'medium')>
                    Medium
                </option>
                <option value="high" @selected(old('priority', $project->priority) == 'high')>
                    High
                </option>
            </select>
        </div>

    </div>

    <!-- Action -->
    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
            Hủy
        </a>
        <button class="btn btn-success px-4">
            <i class="bi bi-save"></i> Lưu thay đổi
        </button>
    </div>

</form>
@endsection