@extends('layout.app')

@section('title', 'Chuyển đổi ý tưởng')

@section('content')

<h4 class="mb-1 fw-bold">Chuyển đổi ý tưởng</h4>
<p class="text-muted mb-4">
    Tạo công việc hoặc dự án từ ý tưởng
</p>

<form method="POST"
    action="{{ route('ideas.handleConvert', $idea->id) }}"
    class="bg-white p-4 rounded-4 shadow-sm">

    @csrf

    <!-- Chọn loại -->
    <div class="mb-3">
        <label class="form-label fw-semibold">Chuyển thành</label>
        <select name="type"
            id="convertType"
            class="form-select"
            required>

            @if ($projects->count() > 0)
            <option value="task">📝 Công việc</option>
            @endif

            <option value="project">📁 Dự án</option>
        </select>

        @if ($projects->count() === 0)
        <small class="text-danger">
            Bạn cần tạo ít nhất 1 dự án trước khi chuyển ý tưởng thành công việc.
        </small>
        @endif
    </div>

    <!-- Tiêu đề -->
    <div class="mb-3">
        <label class="form-label fw-semibold">Tiêu đề</label>
        <input
            name="title"
            class="form-control"
            value="{{ $idea->title }}"
            required>
    </div>

    <!-- Nội dung -->
    <div class="mb-4">
        <label class="form-label fw-semibold">Nội dung</label>
        <textarea
            name="content"
            rows="3"
            class="form-control">{{ $idea->content }}</textarea>
    </div>

    <!-- Gắn vào dự án (CHỈ TASK) -->
    <div class="mb-4" id="projectSelect">
        <label class="form-label fw-semibold">Gắn vào dự án</label>
        <select name="project_id" class="form-select">
            @foreach ($projects as $project)
            <option value="{{ $project->id }}">
                {{ $project->name }}
            </option>
            @endforeach
        </select>
    </div>

    <!-- Deadline + Priority -->
    <div class="row mb-4">

        <!-- Deadline -->
        <div class="col-md-6 mb-3 mb-md-0">
            <label class="form-label fw-semibold">Deadline</label>
            <input
                type="datetime-local"
                name="due_at"
                class="form-control">
        </div>

        <!-- Priority -->
        <div class="col-md-6">
            <label class="form-label fw-semibold">Ưu tiên</label>
            <select name="priority" class="form-select">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>
        </div>

    </div>

    <!-- Action -->
    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('ideas.index') }}"
            class="btn btn-outline-secondary">
            Hủy
        </a>
        <button class="btn btn-success px-4">
            Chuyển đổi
        </button>
    </div>

</form>

<!-- JS ẩn/hiện project -->
<script>
    const typeSelect = document.getElementById('convertType');
    const projectSelect = document.getElementById('projectSelect');

    function toggleProject() {
        projectSelect.style.display =
            typeSelect.value === 'task' ? 'block' : 'none';
    }

    toggleProject();
    typeSelect.addEventListener('change', toggleProject);
</script>

@endsection