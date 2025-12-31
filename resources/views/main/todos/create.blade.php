@extends('layout.app')

@section('title', 'Tạo việc')

@section('content')

<h4 class="mb-4 fw-bold">Tạo việc cần làm</h4>

<form method="POST"
    action="{{ route('todos.store') }}"
    class="bg-white p-4 rounded-4 shadow-sm">

    @csrf

    <div class="mb-3">
        <label class="form-label fw-semibold">Nội dung</label>
        <textarea
            name="title"
            class="form-control"
            rows="3"
            placeholder="Nhập nội dung việc cần làm..."
            required></textarea>
    </div>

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
            title="Việc mới luôn được tạo ở trạng thái Todo. Bạn có thể thay đổi sau khi tạo.">

            <span class="badge rounded-pill bg-light text-dark px-3 py-2">
                🟡 Todo
            </span>

            <i class="bi bi-info-circle text-muted"></i>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('todos.index') }}" class="btn btn-outline-secondary">
            Hủy
        </a>
        <button class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Tạo việc
        </button>
    </div>

</form>
@endsection