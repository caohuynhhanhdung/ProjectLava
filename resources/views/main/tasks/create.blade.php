@extends('layout.app')

@section('title', 'Tạo công việc')

@section('content')

<h4 class="mb-4 fw-bold">Tạo công việc mới</h4>

<form method="POST"
    action="{{ route('tasks.store') }}"
    class="bg-white p-4 rounded-4 shadow-sm">

    @csrf

    <!-- Dự án -->
    <div class="mb-3">
        <label class="form-label fw-semibold">Thuộc dự án</label>
        <select name="project_id" class="form-select" required>
            <option value="">-- Chọn dự án --</option>
            @foreach ($projects as $project)
            <option value="{{ $project->id }}"
                @selected(old('project_id', $selectedProject)==$project->id)>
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
            placeholder="Nhập tên công việc"
            required>
    </div>

    <!-- Mô tả -->
    <div class="mb-4">
        <label class="form-label fw-semibold">Mô tả</label>
        <textarea
            name="description"
            rows="3"
            class="form-control"
            placeholder="Mô tả ngắn công việc"></textarea>
    </div>

    <!-- Deadline - Status - Priority -->
    <div class="row mb-4">
        <!-- Deadline -->
        <div class="col-md-6 mb-3 mb-md-0">
            <label class="form-label fw-semibold">Deadline</label>
            <input
                type="datetime-local"
                name="due_at"
                class="form-control">
        </div>

        <!-- Ưu tiên -->
        <div class="col-md-6">
            <label class="form-label fw-semibold">Ưu tiên</label>
            <select name="priority" class="form-select">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>
        </div>
    </div>

    <!-- Trạng thái (readonly) -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Trạng thái: </label>

        <div
            class="d-inline-flex align-items-center gap-2"
            data-bs-toggle="tooltip"
            data-bs-placement="top"
            title="Công việc mới luôn được tạo ở trạng thái Todo. Bạn có thể thay đổi sau khi tạo.">

            <span class="badge rounded-pill bg-light text-dark px-3 py-2">
                🟡 Todo
            </span>

            <i class="bi bi-info-circle text-muted"></i>
        </div>
    </div>

    <!-- Action -->
    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
            Hủy
        </a>
        <button class="btn btn-success px-4">
            <i class="bi bi-plus-lg"></i> Tạo công việc
        </button>
    </div>

</form>

@endsection