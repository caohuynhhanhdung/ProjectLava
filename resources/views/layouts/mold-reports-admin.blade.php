<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Báo cáo thống kê</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin/general.css') }}">
    <style>
        .progress-container {
            width: 100%;
            background-color: #e5e7eb;
            /* gray-200 */
            border-radius: 9999px;
            height: 12px;
        }

        .progress-bar {
            height: 12px;
            border-radius: 9999px;
            width: var(--w);
        }
    </style>

</head>

<body>
    <div id="root">
        <div class="min-h-screen bg-gray-50">

            <!-- SIDEBAR -->
            <aside id="sidebar"
                class="fixed top-0 left-0 h-full bg-white border-r border-gray-200 transition-all duration-300 z-40 w-64">
                <div class="h-16 flex items-center justify-between px-4 border-b border-gray-200">
                    <h1 id="sidebarTitle" class="text-xl font-bold text-gray-900">Admin Panel</h1>
                    <i id="sidebarIcon" class="ri-admin-line text-xl text-gray-900 hidden"></i>
                    <button id="toggleSidebar"
                        class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 rounded-lg transition-colors cursor-pointer">
                        <i class="ri-menu-fold-line text-xl text-gray-600"></i>
                    </button>
                </div>

                <nav class="p-4 space-y-1">
                    <a class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors cursor-pointer text-gray-700 hover:bg-gray-100"
                        href="{{ route('admin.dashboard') }}">
                        <i class="ri-dashboard-line text-xl"></i>
                        <span class="font-medium whitespace-nowrap menu-text">Tổng quan</span>
                    </a>

                    <a class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors cursor-pointer text-gray-700 hover:bg-gray-100"
                        href="{{ route('admin.users') }}">
                        <i class="ri-user-settings-line text-xl"></i>
                        <span class="font-medium whitespace-nowrap menu-text">Quản lý người dùng</span>
                    </a>

                    <a class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors cursor-pointer text-gray-700 hover:bg-gray-100"
                        href="{{ route('admin.backup') }}">
                        <i class="ri-database-2-line text-xl"></i>
                        <span class="font-medium whitespace-nowrap menu-text">Sao lưu dữ liệu</span>
                    </a>

                    <a class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors cursor-pointer bg-blue-50 text-blue-600"
                        href="{{ route('admin.reports') }}">
                        <i class="ri-bar-chart-box-line text-xl"></i>
                        <span class="font-medium whitespace-nowrap menu-text">Báo cáo thống kê</span>
                    </a>

                    <a class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors cursor-pointer text-gray-700 hover:bg-gray-100"
                        href="{{ route('admin.errors') }}">
                        <i class="ri-bug-line text-xl"></i>
                        <span class="font-medium whitespace-nowrap menu-text">Báo lỗi hệ thống</span>
                    </a>

                    <a class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors cursor-pointer text-gray-700 hover:bg-gray-100"
                        href="{{ route('admin.settings') }}">
                        <i class="ri-settings-3-line text-xl"></i>
                        <span class="font-medium whitespace-nowrap menu-text">Cài đặt hệ thống</span>
                    </a>
                </nav>
            </aside>

            <!-- MAIN -->
            <div id="mainContent" class="transition-all duration-300 ml-64">

                <!-- HEADER -->
                <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">

                    <div class="flex items-center space-x-4">
                        <h2 class="text-lg font-semibold text-gray-900">Báo cáo thống kê</h2>
                    </div>

                    <div class="flex items-center space-x-4">

                        <div class="relative">
                            <button id="notificationBell" class="relative w-10 h-10 flex items-center justify-center hover:bg-gray-100 rounded-lg transition-colors cursor-pointer">
                                <i class="ri-notification-3-line text-xl text-gray-600"></i>
                                <span id="notificationDot" class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full hidden"></span>
                            </button>
                            <!-- Bang thong bao -->
                            <div id="notificationOverlay" class="fixed inset-0 z-10 hidden"></div>
                            <div id="notificationDropdown" class="absolute right-0 mt-2 w-96 bg-white rounded-lg shadow-xl border border-gray-200 z-20 hidden">
                                <div class="flex items-center justify-between p-4 border-b border-gray-200">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">Thông báo</h3>
                                        <p class="text-sm text-gray-500">2 thông báo chưa đọc</p>
                                    </div>
                                    <button id="markAllReadBtn" class="text-sm text-blue-600 hover:text-blue-700 font-medium white space-nowrap cursor-pointer" fdprocessedid="p4fc7n">Đánh dấu tất cả đã đọc</button>
                                </div>
                                <div class="max-h-96 overflow-y-auto">
                                    <div data-notification-list></div>
                                </div>
                                <div class="p-3 border-t border-gray-200 text-center">
                                    <button class="text-sm text-blue-600 hover:text-blue-700 font-medium whitespace-nowrap cursor-pointer" fdprocessedid="bg4q27">Xem tất cả thông báo</button>
                                </div>
                            </div>
                            <!-- End bang thong bao -->
                        </div>

                        <div id="userMenuWrapper" class="relative">

                            <button id="userMenuBtn"
                                class="flex items-center space-x-3 px-3 py-2 hover:bg-gray-100 rounded-lg transition-colors cursor-pointer">

                                @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}"
                                    class="w-8 h-8 rounded-full object-cover user-avatar">
                                @else
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-semibold text-white">AD</span>
                                </div>
                                @endif

                                <div class="text-left">
                                    <p class="text-sm font-medium text-gray-900">{{ $shortName }}</p>
                                    <p class="text-xs text-gray-500">Quản trị viên</p>
                                </div>

                                <i class="ri-arrow-down-s-line text-gray-600"></i>
                            </button>

                            <div id="userMenuOverlay" class="fixed inset-0 z-10 hidden"></div>

                            <div id="userMenuDropdown"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-20 hidden">

                                <a class="flex items-center space-x-2 px-4 py-2 hover:bg-gray-100 transition-colors cursor-pointer"
                                    href="{{ route('admin.profile') }}">
                                    <i class="ri-user-line text-gray-600"></i>
                                    <span class="text-sm text-gray-700">Thông tin cá nhân</span>
                                </a>

                                <a class="flex items-center space-x-2 px-4 py-2 hover:bg-gray-100 transition-colors cursor-pointer"
                                    href="{{ route('admin.settings') }}">
                                    <i class="ri-settings-3-line text-gray-600"></i>
                                    <span class="text-sm text-gray-700">Cài đặt</span>
                                </a>

                                <hr class="my-2 border-gray-200">

                                <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center space-x-2 px-4 py-2 hover:bg-gray-100 transition-colors cursor-pointer text-left">
                                        <i class="ri-logout-box-line text-red-600"></i>
                                        <span class="text-sm text-red-600">Đăng xuất</span>
                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>
                </header>

                <!-- CONTENT -->
                <main class="p-6">
                    @yield('content')
                </main>

            </div>
        </div>
    </div>

    <script src="{{ asset('js/admin/general.js') }}"></script>
    <script src="{{ asset('js/admin/reports.js') }}"></script>
</body>

</html>