@extends('layout.app')

@section('title', 'Cập nhật việc')

@section('content')

<h4 class="mb-4 fw-bold">Cập nhật việc cần làm</h4>

<form method="POST"
    action="{{ route('todos.update', $todo) }}"
    class="bg-white p-4 rounded-4 shadow-sm">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label fw-semibold">Nội dung</label>
        <textarea
            name="title"
            class="form-control"
            rows="3"
            required>{{ old('title', $todo->title) }}</textarea>
    </div>

    <div class="row mb-4">

        <!-- Deadline -->
        <div class="col-md-4 mb-3 mb-md-0">
            <label class="form-label fw-semibold">Deadline</label>
            <input
                type="datetime-local"
                name="due_at"
                class="form-control"
                value="{{ old('due_at', optional($todo->due_at)->format('Y-m-d\TH:i')) }}">
        </div>

        <!-- Trạng thái -->
        <div class="col-md-4 mb-3 mb-md-0">
            <label class="form-label fw-semibold">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="todo" @selected(old('status', $todo->status) == 'todo')>
                    🟡 Todo
                </option>
                <option value="doing" @selected(old('status', $todo->status) == 'doing')>
                    🔵 Doing
                </option>
                <option value="pending" @selected(old('status', $todo->status) == 'pending')>
                    🟠 Pending
                </option>
                <option value="done" @selected(old('status', $todo->status) == 'done')>
                    🟢 Done
                </option>
            </select>
        </div>

        <!-- Ưu tiên -->
        <div class="col-md-4">
            <label class="form-label fw-semibold">Ưu tiên</label>
            <select name="priority" class="form-select">
                <option value="low" @selected(old('priority', $todo->priority) == 'low')>
                    Low
                </option>
                <option value="medium" @selected(old('priority', $todo->priority) == 'medium')>
                    Medium
                </option>
                <option value="high" @selected(old('priority', $todo->priority) == 'high')>
                    High
                </option>
            </select>
        </div>

    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('todos.index') }}" class="btn btn-outline-secondary">
            Hủy
        </a>
        <button class="btn btn-primary">
            <i class="bi bi-save"></i> Lưu
        </button>
    </div>

</form>
@endsection