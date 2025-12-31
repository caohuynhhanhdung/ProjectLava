@extends('layout.app')

@section('title', 'Cài đặt')

@section('content')

<h3 class="mb-1 fw-bold">Setting</h3>
<p class="text-muted mb-4">Cài đặt tài khoản cá nhân</p>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-4">

    <!-- LEFT PROFILE -->
    <div class="col-md-4">
        <div class="bg-white p-4 rounded-4 shadow-sm text-center">

            <!-- Avatar -->
            <form id="avatarForm" method="POST" action="{{ route('settings.updateAvatar') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3 position-relative d-inline-block">
                    <div id="avatarPreviewContainer">
                        @if($user->avatar)
                        <img id="avatarImg" src="{{ asset('storage/' . $user->avatar) }}?t={{ time() }}"
                            class="rounded-circle shadow-sm object-fit-cover"
                            style="width:120px; height:120px; border: 3px solid #e6faf7;">
                        @else
                        <div id="avatarPlaceholder" class="rounded-circle mx-auto shadow-sm"
                            style="width:120px; height:120px; background:#e6faf7; display:flex; align-items:center; justify-content:center; font-size:48px; color:#18bfb0;">
                            <i class="bi bi-person"></i>
                        </div>
                        @endif
                    </div>

                    <label for="avatarInput" class="position-absolute bottom-0 end-0 bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center cursor-pointer"
                        style="width: 32px; height: 32px; border: 1px solid #ddd; z-index: 10;">
                        <i class="bi bi-camera-fill text-dark" style="font-size: 14px;"></i>
                    </label>

                    <input type="file"
                        name="avatar"
                        id="avatarInput"
                        class="d-none"
                        accept="image/png, image/jpeg, image/jpg, image/gif"
                        onchange="handleAvatarChange(this)">
                </div>

                <div id="saveAvatarActions" class="d-none mt-2">
                    <button type="submit" class="btn btn-sm btn-info px-3 rounded-pill">Lưu ảnh</button>
                    <button type="button" class="btn btn-sm btn-light px-3 rounded-pill" onclick="window.location.reload()">Hủy</button>
                </div>
            </form>

            <h5 class="fw-bold">✨ {{ $user->name }} ✨</h5>
            <p class="text-muted small">{{ $user->email }}</p>

            <hr>

            <div class="d-grid gap-2 text-start">
                <button class="btn btn-outline-secondary btn-sm" disabled>
                    <i class="bi bi-download"></i> Xuất nhật ký
                </button>
                <button class="btn btn-outline-secondary btn-sm" disabled>
                    <i class="bi bi-database"></i> Xuất dữ liệu
                </button>
                <form method="POST" action="{{ route('settings.resetPassword') }}">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm w-100"
                        onclick="return confirm('Reset mật khẩu về Abc123?')">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset mật khẩu
                    </button>
                </form>
            </div>

        </div>
    </div>

    <!-- RIGHT CONTENT -->
    <div class="col-md-8">
        <div class="bg-white p-4 rounded-4 shadow-sm">

            <!-- Tabs -->
            <ul class="nav nav-pills mb-4" id="settingTabs">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-account">Tài khoản</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-report">Báo lỗi hệ thống</button>
                </li>
            </ul>

            <div class="tab-content">
                <!--TÀI KHOẢN-->
                <div class="tab-pane fade show active" id="tab-account">
                    <hr>

                    <!-- Đổi tên -->
                    <h5 class="fw-bold mb-2">Tên tài khoản</h5>
                    <form method="POST" action="{{ route('settings.updateName') }}">
                        @csrf
                        <label class="form-label">{{ $global_system_name }} nên gọi bạn là gì?</label>
                        <input type="text"
                            name="name"
                            class="form-control mb-2"
                            value="{{ old('name', $user->name) }}">
                        <button class="btn btn-set btn-sm">
                            Lưu thay đổi
                        </button>
                    </form>

                    <hr>

                    <!-- Đổi mật khẩu -->
                    <h5 class="fw-bold mb-2">Mật khẩu</h5>

                    <form method="POST" action="{{ route('settings.updatePassword') }}">
                        @csrf

                        <div class="mb-2">
                            <input type="password"
                                name="current_password"
                                class="form-control"
                                placeholder="Mật khẩu hiện tại">
                        </div>

                        <div class="mb-2">
                            <input type="password"
                                name="new_password"
                                class="form-control"
                                placeholder="Mật khẩu mới">
                        </div>

                        <div class="mb-3">
                            <input type="password"
                                name="new_password_confirmation"
                                class="form-control"
                                placeholder="Xác nhận mật khẩu mới">
                        </div>

                        <button class="btn btn-set btn-sm">
                            Đổi mật khẩu
                        </button>
                    </form>
                </div>

                <!--BÁO LỖI-->
                <div class="tab-pane fade" id="tab-report">
                    <hr>

                    <h5 class="fw-bold mb-2">Báo cáo sự cố</h5>
                    <p class="text-muted small">Nếu bạn gặp sự cố, hãy mô tả chi tiết để {{ $global_system_name }} hỗ trợ</p>

                    <form method="POST" action="{{ route('user.errors.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Sự cố gặp phải</label>
                            <input type="text" name="title" class="form-control" placeholder="Ví dụ: Không thể tải ảnh đại diện..." required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Liên quan đến</label>
                                <select name="category" class="form-select">
                                    <option value="Giao diện">Giao diện</option>
                                    <option value="Chức năng">Chức năng</option>
                                    <option value="Tài khoản">Tài khoản</option>
                                    <option value="Khác">Khác</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Mức độ ưu tiên</label>
                                <select name="level" class="form-select text-danger fw-bold">
                                    <option value="Thấp">Thấp</option>
                                    <option value="Trung bình">Trung bình</option>
                                    <option value="Cao" selected>Cao</option>
                                    <option value="Nghiêm trọng">Nghiêm trọng</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Mô tả chi tiết</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Mô tả các bước dẫn đến lỗi..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="bi bi-send-fill me-1"></i> Gửi báo cáo
                        </button>
                    </form>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">Lịch sử của bạn</h6>
                    <div class="table-responsive">
                        <table class="table table-sm small">
                            <thead class="table-light">
                                <tr>
                                    <th>Tiêu đề</th>
                                    <th>Trạng thái</th>
                                    <th>Ngày gửi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(\App\Models\Admin\ErrorReport::where('user_id', auth()->id())->latest()->get() as $error)
                                <tr>
                                    <td>{{ $error->title }}</td>
                                    <td>
                                        <span class="badge {{ 
                                                    $error->status == 'Đã giải quyết' ? 'bg-success' : 
                                                    ($error->status == 'Đang xử lý' ? 'bg-info' : 'bg-warning text-dark') 
                                                }}">
                                            {{ $error->status }}
                                        </span>
                                    </td>
                                    <td>{{ $error->created_at->format('d/m/Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Chưa có báo cáo nào</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@push('script-set')
<script>
    function handleAvatarChange(input) {
        const file = input.files[0];
        const maxSize = 2 * 1024 * 1024; // 2MB
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];

        if (file) {
            const actions = document.getElementById('saveAvatarActions');
            const container = document.getElementById('avatarPreviewContainer');

            // 1. Kiểm tra định dạng file
            if (!allowedTypes.includes(file.type)) {
                showToast("Định dạng file không hợp lệ! Vui lòng chọn ảnh (jpg, png, gif)", "danger");
                input.value = "";
                actions.classList.add('d-none');
                return;
            }

            // 2. Kiểm tra dung lượng file
            if (file.size > maxSize) {
                showToast("Ảnh quá lớn! Vui lòng chọn ảnh dưới 2MB", "danger");
                input.value = "";
                actions.classList.add('d-none');
                return;
            }

            // 3. Nếu mọi thứ hợp lệ -> Preview ảnh
            const reader = new FileReader();
            reader.onload = function(e) {
                container.innerHTML = `
                <img src="${e.target.result}" 
                     class="rounded-circle shadow-sm object-fit-cover" 
                     style="width:120px; height:120px; border: 3px solid #18bfb0;">
            `;

                // Hiện nút bấm để người dùng chủ động Save
                actions.classList.remove('d-none');
                showToast("Đã chọn ảnh hợp lệ! Hãy nhấn 'Lưu'.", "info");
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush

@push('style-set')
<style>
    .btn-set {
        background: #bcfbf6ff;
        color: #033f39b7;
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