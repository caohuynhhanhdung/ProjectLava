@extends('layout.app')

@section('title', 'Ý tưởng')

@section('content')

<h3 class="mb-1 fw-bold">Nhật ký ý tưởng</h3>
<p class="text-muted mb-4">Lưu trữ tất cả các ý tưởng ngẫu nhiên của bạn</p>

<!-- TOOLBAR -->
<form method="GET" class="bg-white p-3 rounded-3 mb-4 d-flex gap-3 align-items-center">

    <!-- Search -->
    <div class="flex-grow-1">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="form-control"
            placeholder="🔍 Tìm kiếm ý tưởng...">
    </div>

    <!-- Status -->
    <select name="status" class="form-select" style="max-width: 150px">
        <option value="all">Trạng thái</option>
        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
            Đang chờ
        </option>
        <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>
            Đã chuyển
        </option>
    </select>

    <button class="btn btn-filter">Lọc</button>

</form>

@if ($ideas->isEmpty())
<div class="text-muted text-center py-5">
    <i class="bi bi-lightbulb fs-1 d-block mb-2"></i>
    Chưa có ý tưởng nào
</div>
@else

<div class="row g-4">
    @foreach ($ideas as $idea)
    <div class="col-12 col-md-6 col-lg-4">

        <div class="idea-card {{ $idea->status === 'converted' ? 'idea-converted-border' : 'idea-draft-border' }}"
            id="idea-card-{{ $idea->id }}">

            {{-- VIEW MODE --}}
            <div class="idea-view">

                <div class="d-flex align-items-start justify-content-between mb-2">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $idea->title }}</h6>
                        <!--<span class="idea-status {{ $idea->status }}">
                            {{ ucfirst($idea->status) }}-->
                        </span>
                    </div>
                </div>

                <p class="idea-desc text-muted small">
                    {!! nl2br(e($idea->content ?? 'Chưa có nội dung')) !!}
                </p>

                <button class="idea-expand-btn">
                    Xem ý tưởng
                </button>

                <div class="d-flex gap-2 mt-3 idea-actions flex-wrap">

                    <button
                        class="btn btn-sm btn-outline-dark btn-edit-idea"
                        data-id="{{ $idea->id }}">
                        <i class="bi bi-pencil"></i>
                    </button>

                    <form method="POST"
                        action="{{ route('ideas.destroy', $idea->id) }}"
                        onsubmit="return confirm('Xóa ý tưởng?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>

                    @if ($idea->status === 'converted')
                    <span class="btn btn-sm btn-primary">
                        ✨ Đã trở thành
                        {{ $idea->converted_type === 'task' ? 'công việc' : 'dự án' }}
                    </span>
                    @else
                    <a href="{{ route('ideas.convert', $idea->id) }}"
                        class="btn btn-sm btn-outline-primary">
                        🌙 Ý tưởng đang chờ...
                    </a>
                    @endif
                </div>
            </div>

            {{-- EDIT MODE --}}
            <div class="idea-edit d-none">
                <input type="text"
                    class="form-control mb-2 idea-title"
                    value="{{ $idea->title }}">

                <textarea class="form-control mb-2 idea-content"
                    rows="4">{{ $idea->content }}</textarea>

                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-primary btn-save-idea"
                        data-id="{{ $idea->id }}">
                        Lưu lại
                    </button>

                    <button class="btn btn-sm btn-light btn-cancel-edit">
                        Quay về
                    </button>
                </div>
            </div>

        </div>
    </div>
    @endforeach
</div>

@endif
@endsection

@push('style-idea')
<style>
    .btn-filter {
        background-color: #9df0e5;
        border: none;
        color: #034d45;
    }

    .btn-filter:hover {
        background-color: #7fe5d8;
    }

    /* Idea card */
    .idea-card {
        background: #fff;
        border-radius: 18px;
        padding: 18px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .06);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .idea-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 32px rgba(0, 0, 0, .1);
    }

    /* Border by status */
    .idea-draft-border {
        border-left: 6px solid #6ed8b8ff;
    }

    .idea-converted-border {
        border-left: 6px solid #169d80ff;
    }

    /* Status badge */
    .idea-status {
        font-size: .75rem;
        padding: 4px 10px;
        border-radius: 999px;
    }

    .idea-status.draft {
        background: rgba(32, 24, 191, .12);
        color: #0b0d6f;
    }

    .idea-status.converted {
        background: rgba(24, 191, 176, .15);
        color: #0b6f66;
    }

    /* Description */
    .idea-desc {
        display: -webkit-box;
        line-clamp: 1;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.5;
        max-height: 6em;
    }

    .idea-card.expanded .idea-desc {
        line-clamp: unset;
        -webkit-line-clamp: unset;
        max-height: none;
    }

    /* Expand button */
    .idea-expand-btn {
        background: none;
        border: none;
        padding: 0;
        margin-top: 6px;
        font-size: .8rem;
        color: #0a6b70;
        font-style: italic;
        cursor: pointer;
        opacity: .85;
    }

    .idea-expand-btn:hover {
        opacity: 1;
        text-decoration: underline;
    }

    /* Actions */
    .idea-actions {
        margin-top: .5rem;
    }
</style>
@endpush

@push('script-idea')
<script>
    /* Edit mode */
    document.querySelectorAll('.btn-edit-idea').forEach(btn => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.idea-card');
            card.querySelector('.idea-view').classList.add('d-none');
            card.querySelector('.idea-edit').classList.remove('d-none');
        });
    });

    document.querySelectorAll('.btn-cancel-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.idea-card');
            card.querySelector('.idea-edit').classList.add('d-none');
            card.querySelector('.idea-view').classList.remove('d-none');
        });
    });

    /* Save */
    document.querySelectorAll('.btn-save-idea').forEach(btn => {
        btn.addEventListener('click', async () => {
            const card = btn.closest('.idea-card');
            const id = btn.dataset.id;

            const title = card.querySelector('.idea-title').value;
            const content = card.querySelector('.idea-content').value;

            const res = await fetch(`/ideas/${id}/update-inline`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({
                    title,
                    content
                })
            });

            if (res.ok) location.reload();
        });
    });

    /* Expand */
    document.querySelectorAll('.idea-expand-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.idea-card');
            card.classList.toggle('expanded');
            btn.textContent = card.classList.contains('expanded') ?
                'Gấp ý tưởng lại' :
                'Xem ý tưởng';
        });
    });
</script>
@endpush