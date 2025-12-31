<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $global_system_name)</title>

    <style>
        :root {
            --green-bg: #f0fffd;
            --green-primary: #18bfb0;
            --green-primary-light: #9df0e5;
            --green-primary-dark: #0b6f66;
            --green-text: #033f39;
            --green-border: #aee8df;
        }

        body {
            margin: 0;
            background: var(--green-bg);
            color: var(--green-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        .navbar {
            background: var(--green-primary);
            height: 60px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.4rem;
            color: white !important;
            white-space: nowrap;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            color: var(--green-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .navbar-actions {
            display: flex;
            gap: 12px;
        }

        .circle-btn {
            width: 40px;
            height: 40px;
            border: 2px solid var(--green-bg);
            border-radius: 50%;
            background: white;
            color: var(--green-primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .circle-btn:hover {
            animation: gear-swing 2s ease-in-out infinite;
            will-change: transform;
        }

        @keyframes gear-swing {
            0% {
                transform: rotate(-45deg);
            }

            50% {
                transform: rotate(45deg);
            }

            100% {
                transform: rotate(-45deg);
            }
        }

        /* APP LAYOUT */
        .app-wrapper {
            flex: 1;
            display: flex;
            min-height: calc(100vh - 60px);
        }

        /* SIDEBAR */
        .sidebar {
            width: 200px;
            background: var(--green-primary-light);
            padding: 12px;
            transition: all 0.25s ease;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar.collapsed {
            width: 70px;
        }

        .sidebar.collapsed a,
        .sidebar.collapsed button {
            justify-content: center;
        }

        .sidebar-menu i {
            font-size: 20px;
            min-width: 20px;
            text-align: center;
        }

        .sidebar-toggle {
            background: var(--green-bg);
            border: none;
            border-radius: 10px;
            font-size: 20px;
            margin-bottom: 12px;
            color: var(--green-text);

            width: 100%;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding: 5px 12px;
            transition: all 0.25s ease;
        }

        .sidebar-toggle i {
            min-width: 18px;
            text-align: center;
        }

        .sidebar-menu a,
        .sidebar-menu button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 6px;
            margin-bottom: 3px;
            border-radius: 10px;
            border: none;
            background: none;
            color: var(--green-text);
            text-decoration: none;
            font-size: 1rem;
        }

        .sidebar-menu a:hover,
        .sidebar-menu button:hover {
            background: var(--green-primary);
            color: white;
        }

        .sidebar-menu a.active {
            background: var(--green-primary);
            color: white !important;
            font-weight: 600;
        }

        .sidebar-menu a.active i {
            color: #ffffffff;
        }

        .sidebar.collapsed span {
            display: none;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 24px;
            background: var(--green-bg);
            transition: all 0.25s ease;
        }

        /* FOOTER */
        footer {
            background: var(--green-primary);
            color: white;
            text-align: center;
            padding: 10px;
        }

        /* QUICK IDEA BUTTON */
        .quick-idea-btn {
            position: fixed;
            right: 24px;
            bottom: 24px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            border: none;
            background: var(--green-primary);
            color: white;
            font-size: 22px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
            z-index: 999;
        }

        .quick-idea-btn:hover {
            transform: scale(1.2) rotate(9deg);
            background-color: #ffd166;
        }

        /* FORM QUICK IDEA */
        .quick-idea-panel {
            position: fixed;
            right: -360px;
            bottom: 90px;
            width: 320px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
            transition: right .25s ease;
            z-index: 1000;
        }

        .quick-idea-panel.show {
            right: 20px;
        }

        .panel-header {
            padding: 12px 16px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }

        .panel-header button {
            background: none;
            border: none;
            font-size: 20px;
        }

        .panel-body {
            padding: 12px 16px;
        }

        .panel-footer {
            padding: 12px 16px;
        }

        /* QUICK NOTI*/
        .toast-container {
            z-index: 3000;
            pointer-events: none;
            position: fixed;
            flex-direction: column;
            align-items: flex-end;
        }

        .toast {
            pointer-events: auto;
            border: none;
            border-radius: 12px;
            overflow: hidden;

            width: auto !important;
            max-width: 90vw;
            min-width: 200px;
            white-space: nowrap;
        }

        .toast.fade.show {
            animation: slideInFromRight 0.3s ease-out;
        }

        @keyframes slideInFromRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .sidebar {
                width: 70px;
            }

            .sidebar span {
                display: none;
            }

            .sidebar a,
            .sidebar button {
                justify-content: center;
                padding: 10px 0;
            }

            .sidebar.show-mobile-expanded {
                width: 200px;
                position: absolute;
                height: 100%;
                z-index: 1050;
            }

            .sidebar.show-mobile-expanded a,
            .sidebar.show-mobile-expanded button {
                justify-content: flex-start;
                padding-left: 15px;
            }

            .sidebar.show-mobile-expanded span {
                display: inline;
            }

            .sidebar .sidebar-toggle {
                justify-content: flex-start !important;
                padding-left: 13px;
            }

            .main-content {
                padding: 15px;
                margin-left: 0;
            }

            .toast {
                white-space: normal;
                max-width: calc(100vw - 40px);
            }
        }

        /* NOTIFICATION */
        .notification-item {
            transition: background-color 0.2s ease;
        }

        .notification-item:hover {
            background-color: #f8f9fa !important;
        }

        .icon-box-small {
            width: 40px;
            height: 40px;
            background: #f0fdfc;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>

    @stack('style-home')

    @stack('style-project')
    @stack('style-task')
    @stack('style-todo')
    @stack('style-idea')

    @stack('style-calendar')
    @stack('style-log')

    @stack('style-set')
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar px-4">
        <div class="container-fluid d-flex justify-content-between align-items-center">

            <a class="navbar-brand" href="#">
                <div class="logo-icon">
                    <i class="bi bi-kanban"></i>
                </div>
                {{ $global_system_name }}
            </a>

            <!-- THÔNG BÁO -->
            <div class="navbar-actions d-flex gap-2">
                <div class="dropdown">
                    <div class="circle-btn text-warning position-relative cursor-pointer" id="bellDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell-fill"></i>
                        <span id="notification-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display: none; font-size: 0.6rem;">
                            0
                        </span>
                    </div>

                    <div class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 p-0" aria-labelledby="bellDropdown" style="width: 320px; max-height: 400px; overflow-y: auto;">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Thông báo</span>
                            <button onclick="markAllAsRead()" class="btn btn-sm text-primary p-0" style="font-size: 0.8rem;">
                                Đánh dấu đã đọc
                            </button>
                        </div>
                        <div id="notification-list">
                            <div class="p-3 text-center text-muted">Đang tải...</div>
                        </div>
                        <a href="javascript:void(0)" class="dropdown-item text-center py-2 border-top text-primary fw-bold"
                            data-bs-toggle="modal" data-bs-target="#allNotificationsModal">
                            Xem tất cả
                        </a>
                    </div>
                </div>

                <!--AVATAR NGƯỜI DÙNG -->
                <div class="circle-btn overflow-hidden">
                    @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" style="width:100%; height:100%; object-fit:cover;">
                    @else
                    <i class="bi bi-person"></i>
                    @endif
                </div>
            </div>

        </div>
    </nav>

    <!-- APP -->
    <div class="app-wrapper">

        <!-- SIDEBAR -->
        <aside id="sidebar" class="sidebar">

            <button id="sidebarToggle" class="sidebar-toggle">
                <i class="bi bi-list"></i>
            </button>

            <div class="sidebar-menu">
                <a href="{{ route('home') }}" class="{{ Request::is('home*') ? 'active' : '' }}">
                    <i class="bi bi-house"></i><span>Trang chủ</span></a>

                <a href="{{ route('projects.index') }}" class="{{ Request::is('projects*') ? 'active' : '' }}">
                    <i class="bi bi-folder"></i><span>Dự án</span></a>

                <a href="{{ route('tasks.index') }}" class="{{ Request::is('tasks*') ? 'active' : '' }}">
                    <i class="bi bi-briefcase"></i><span>Công việc</span></a>

                <a href="{{ route('todos.index') }}" class="{{ Request::is('todos*') ? 'active' : '' }}">
                    <i class="bi bi-check2-square"></i><span>Todo</span></a>

                <a href="{{ route('ideas.index') }}" class="{{ Request::is('ideas*') ? 'active' : '' }}">
                    <i class="bi bi-lightbulb"></i><span>Ý tưởng</span></a>

                <a href="{{ route('calendar.index') }}" class="{{ Request::is('calendar*') ? 'active' : '' }}">
                    <i class="bi bi-calendar"></i><span>Kế hoạch cá nhân</span></a>

                <a href="{{ route('reports.index') }}" class="{{ Request::is('reports*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up"></i><span>Tiến độ</span></a>

                <hr>

                <a href="{{ route('trash') }}" class="{{ Request::is('trash*') ? 'active' : '' }}">
                    <i class="bi bi-trash"></i><span>Thùng rác</span></a>

                <hr>

                <a href="{{ route('settings') }}" class="{{ Request::is('settings*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i><span>Cài đặt</span></a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="logout-btn">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Đăng xuất</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN -->
        <main class="main-content">
            @yield('content')
        </main>

    </div>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} – {{ $global_system_name }}. Dự án đồ sộ - Quản lý dễ dàng!
    </footer>

    <!-- ===========================================
    | Ý TƯỞNG NHANH, THÔNG BÁO VÀ AVATAR NGƯỜI DÙNG
    ================================================ -->

    <!-- QUICK IDEA -->
    <button class="quick-idea-btn" title="Ghi ý tưởng nhanh">
        <i class="bi bi-feather"></i>
    </button>

    <!-- QUICK IDEA PANEL -->
    <div id="quickIdeaPanel" class="quick-idea-panel">

        <form id="quickIdeaForm">
            @csrf

            <div class="panel-header">
                <strong>Ghi ý tưởng nhanh</strong>
                <button type="button" id="closeQuickIdea">×</button>
            </div>

            <div class="panel-body">
                <input
                    type="text"
                    name="title"
                    class="form-control mb-2"
                    placeholder="Tên ý tưởng..."
                    required>

                <textarea
                    name="content"
                    class="form-control"
                    rows="4"
                    placeholder="Nội dung (có thể để trống)..."></textarea>
            </div>

            <div class="panel-footer">
                <button class="btn btn-primary w-100">
                    Lưu ý tưởng
                </button>
            </div>
        </form>

    </div>

    <!--THÔNG BÁO-->
    <div class="modal fade" id="allNotificationsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="modal-title fw-bold">Tất cả thông báo</h5>
                    <div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body p-0" style="max-height: 500px; overflow-y: auto;" id="modal-notification-list"></div>
                <div>
                    <button onclick="deleteAllNotes()" class="btn btn-sm btn-outline-danger border-0 pb-2" style="font-size: 0.75rem;">
                        <i class="bi bi-trash"></i> Xóa tất cả
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- ===========================================
    | JS
    ================================================ -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!--SIDE BAR-->
    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');

        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth <= 600) {
                sidebar.classList.toggle('show-mobile-expanded');
            } else {
                sidebar.classList.toggle('collapsed');
            }
        });
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 600 &&
                !sidebar.contains(e.target) &&
                !toggleBtn.contains(e.target)) {
                sidebar.classList.remove('show-mobile-expanded');
            }
        });
    </script>

    <!-- Ý TƯỞNG NHANH -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quickBtn = document.querySelector('.quick-idea-btn');
            const panel = document.getElementById('quickIdeaPanel');
            const closeBtn = document.getElementById('closeQuickIdea');
            const form = document.getElementById('quickIdeaForm');

            if (quickBtn) {
                quickBtn.addEventListener('click', (e) => {
                    e.stopPropagation(); // Ngăn chặn sự kiện lan tỏa
                    panel.classList.toggle('show');
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    panel.classList.remove('show');
                });
            }

            if (form) {
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const submitBtn = form.querySelector('button');
                    const originalText = submitBtn.innerText;

                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

                    try {
                        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
                        const res = await fetch("{{ route('ideas.quick.store') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': tokenMeta ? tokenMeta.content : '',
                                'Accept': 'application/json'
                            },
                            body: new FormData(form)
                        });

                        if (res.ok) {
                            form.reset();
                            panel.classList.remove('show');
                            const messages = [
                                'Ý tưởng đã được ghi lại ✨',
                                'Bạn có thể quay lại ý tưởng này bất cứ lúc nào ✏️',
                                'Wow! Ý tưởng mới đây rồi 💛',
                                '{{ $global_system_name }} đã lưu ý tưởng cho bạn rồi đó 😎',
                                'Một ý tưởng nóng hổi vừa ra lò 🔥'
                            ];
                            showToast(messages[Math.floor(Math.random() * messages.length)]);
                        } else {
                            throw new Error('Server error');
                        }
                    } catch (error) {
                        showToast('Không lưu được, thử lại nhé! ❌');
                    } finally {
                        submitBtn.disabled = false;
                        submitBtn.innerText = originalText;
                    }
                });
            }
        });

        function showToast(message) {
            let container = document.querySelector('.toast-container');
            if (!container) {
                container = document.createElement('div');
                container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
                document.body.appendChild(container);
            }

            const id = 'toast-' + Date.now();
            const html = `
            <div id="${id}" class="toast show shadow-sm" role="alert" aria-live="assertive" aria-atomic="true" 
                style="background: #9df0e5; border:none; border-radius:12px;">
                <div class="d-flex align-items-center p-2">
                    <div class="toast-body" style="color: #032b27ff; font-weight:semibold; white-space: nowrap;">
                        ${message}
                    </div>
                    <button type="button" class="btn-close ms-auto me-2" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>`;

            container.insertAdjacentHTML('beforeend', html);
            const node = document.getElementById(id);
            setTimeout(() => {
                if (node) {
                    node.classList.remove('show');
                    setTimeout(() => node.remove(), 500);
                }
            }, 3000);
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(
                document.querySelectorAll('[data-bs-toggle="tooltip"]')
            );

            tooltipTriggerList.forEach(el => {
                new bootstrap.Tooltip(el);
            });
        });
    </script>

    <!-- THÔNG BÁO -->
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        document.addEventListener('DOMContentLoaded', function() {
            fetchNotifications();
        });

        function fetchNotifications() {
            fetch('/api/notifications')
                .then(response => response.json())
                .then(data => {
                    const countBadge = document.getElementById('notification-count');
                    const bellList = document.getElementById('notification-list');
                    const modalList = document.getElementById('modal-notification-list');

                    // 1. Cập nhật số lượng
                    if (data.unread > 0) {
                        countBadge.innerText = data.unread;
                        countBadge.style.display = 'block';
                    } else {
                        countBadge.style.display = 'none';
                    }

                    // 2. Nếu không có thông báo
                    if (data.data.length === 0) {
                        const emptyHtml = '<div class="p-4 text-center text-muted"><i class="bi bi-bell-slash fs-4"></i><br>Không có thông báo mới</div>';
                        if (bellList) bellList.innerHTML = emptyHtml;
                        if (modalList) modalList.innerHTML = emptyHtml;
                        return;
                    }

                    // 3. Tạo danh sách HTML
                    let html = '';
                    data.data.forEach(item => {
                        // Nếu chưa đọc thì nền sáng, đã đọc thì nền trắng
                        const bgClass = item.is_read ? 'bg-white' : 'bg-light';

                        // Nút đánh dấu đã đọc (chỉ hiện khi chưa đọc)
                        const markReadBtn = !item.is_read ?
                            `<button onclick="markRead(event, ${item.id})" class="btn btn-sm text-primary p-0 me-2" title="Đánh dấu đã đọc"><i class="bi bi-check-circle-fill"></i></button>` :
                            `<span class="text-muted me-2" title="Đã đọc"><i class="bi bi-check2-all"></i></span>`;

                        html += `
                    <div class="p-3 border-bottom ${bgClass} position-relative notification-item">
                        <div class="d-flex align-items-start">
                            <div class="icon-box-small me-3 text-${item.color || 'primary'}">
                                <i class="bi bi-info-circle"></i>
                            </div>
                            
                            <div style="flex: 1;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="fw-bold mb-1" style="font-size: 0.9rem;">${item.title}</div>
                                    <div class="d-flex align-items-center">
                                        ${markReadBtn}
                                        <button onclick="deleteNote(event, ${item.id})" class="btn-close" style="font-size: 0.65rem;"></button>
                                    </div>
                                </div>
                                <div class="text-muted" style="font-size: 0.8rem; line-height: 1.4;">${item.message}</div>
                                <div class="text-end text-muted mt-1" style="font-size: 0.65rem;">${new Date(item.created_at).toLocaleString('vi-VN')}</div>
                            </div>
                        </div>
                    </div>
                    `;
                    });

                    if (bellList) bellList.innerHTML = html;
                    if (modalList) modalList.innerHTML = html;
                })
                .catch(err => console.error(err));
        }

        // Hàm đánh dấu 1 tin là đã đọc
        function markRead(event, id) {
            // Ngăn sự kiện click lan ra ngoài (quan trọng)
            if (event) event.stopPropagation();

            const btn = event.target.closest('button');
            const itemRow = btn.closest('.notification-item');
            if (itemRow) {
                itemRow.classList.remove('bg-light');
                itemRow.classList.add('bg-white');
                btn.remove(); // Xóa nút tick đi
            }

            // Gọi API
            fetch(`/api/notifications/${id}/mark-read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    fetchNotifications();
                });
        }

        // Hàm đánh dấu tất cả đã đọc
        function markAllAsRead() {
            fetch('/api/notifications/mark-all-read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) fetchNotifications();
                });
        }

        // Hàm xóa 1 thông báo
        function deleteNote(event, id) {
            if (event) event.stopPropagation();

            if (!confirm('Xóa thông báo này?')) return;

            fetch(`/api/notifications/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) fetchNotifications();
                });
        }

        // Hàm xóa tất cả thông báo
        function deleteAllNotes() {
            if (!confirm('Bạn chắc chắn muốn xóa SẠCH thông báo chứ?')) return;

            fetch('/api/notifications/delete-all', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => {
                    if (!res.ok) throw new Error('Lỗi mạng hoặc lỗi server');
                    return res.json();
                })
                .then(data => {
                    if (data.success) {
                        fetchNotifications();
                        // Đóng modal sau khi xóa
                        const modalEl = document.getElementById('allNotificationsModal');
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert("Không thể xóa");
                });
        }
    </script>

    @stack('script-idea')
    @stack('script-calendar')
    @stack('script-log')
    @stack('script-set')
</body>

</html>