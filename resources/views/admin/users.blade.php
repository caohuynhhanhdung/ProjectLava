@php
use Illuminate\Support\Str;

$user = Auth::user();
$shortName = $user
? Str::of($user->name)->trim()->explode(' ')->last()
: '';
@endphp

@extends('layouts.mold-users-admin')

@section('content')

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Quản lý người dùng</h1>
            <p class="text-sm text-gray-600 mt-1">Quản lý tài khoản và quyền truy cập của người dùng</p>
        </div>

        <button id="openAddUserModal" class="flex items-center space-x-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors cursor-pointer whitespace-nowrap">
            <i class="ri-user-add-line"></i>
            <span>Thêm người dùng</span>
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Tổng số người dùng</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalUsers }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="ri-user-line text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Đang hoạt động</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $activeUsers }}</p>
                </div>
                <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                    <i class="ri-user-star-line text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Bị khóa</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $lockedUsers }}</p>
                </div>
                <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center">
                    <i class="ri-user-forbid-line text-2xl text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            <div id="filterContainer" class="flex items-center space-x-2">
                <button id="btnAll" data-filter="all" class="filter-btn px-4 py-2 rounded-lg transition-colors cursor-pointer whitespace-nowrap bg-blue-600 text-white">Tất cả</button>
                <button id="btnActive" data-filter="active" class="filter-btn px-4 py-2 rounded-lg transition-colors cursor-pointer whitespace-nowrap bg-gray-100 text-gray-700 hover:bg-gray-200">Hoạt động</button>
                <button id="btnLocked" data-filter="locked" class="filter-btn px-4 py-2 rounded-lg transition-colors cursor-pointer whitespace-nowrap bg-gray-100 text-gray-700 hover:bg-gray-200">Bị khóa</button>
            </div>
            <div class="relative">
                <i class="ri-search-line absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input id="searchInput" placeholder="Tìm kiếm theo tên, email, số điện thoại..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 w-full md:w-80 text-sm" type="text" value>
            </div>
        </div>
    </div>

    <div id="userTableContainer" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Người dùng</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Liên hệ</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Ngày đăng ký</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Đăng nhập cuối</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">Thao tác</th>
                    </tr>
                </thead>
                <!-- <tbody id="usersTableBody" class="divide-y divide-gray-200">
                    <tr data-status="active" class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-sm font-semibold text-blue-600">N</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Nguyễn Văn A</p>
                                    <p class="text-xs text-gray-500">
                                        ID: 
                                        1
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-900">nguyenvana@gmail.com</p>
                            <p class="text-xs text-gray-500">0901354567</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap bg-green-100 text-green-800">Hoạt động</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">15/01/2024</td>
                        <td class="px-6 py-4 text-sm text-gray-900">20/01/2024 14:30</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <button data-open-edit-modal class="w-8 h-8 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer" title="Chỉnh sửa">
                                    <i class="ri-edit-line"></i>
                                </button>
                                <button data-reset-password class="w-8 h-8 flex items-center justify-center text-orange-600 hover:bg-orange-50 rounded-lg transition-colors cursor-pointer" title="Reset mật khẩu">
                                    <i class="ri-lock-password-line"></i>
                                </button>                                                
                                <button data-lock-user class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Khóa tài khoản">
                                    <i class="ri-forbid-line"></i>
                                </button>                                                    
                                <button data-delete-user class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Xóa">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </div>                      
                        </td>
                    </tr>
                    <tr data-status="active" class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-sm font-semibold text-blue-600">T</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Trần Thị B</p>
                                    <p class="text-xs text-gray-500">
                                        ID: 
                                        2
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-900">tranthib@gmail.com</p>
                            <p class="text-xs text-gray-500">0901234567</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap bg-green-100 text-green-800">Hoạt động</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">18/01/2024</td>
                        <td class="px-6 py-4 text-sm text-gray-900">20/01/2024 10:15</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <button data-open-edit-modal class="w-8 h-8 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer" title="Chỉnh sửa">
                                    <i class="ri-edit-line"></i>
                                </button>
                                <button data-reset-password class="w-8 h-8 flex items-center justify-center text-orange-600 hover:bg-orange-50 rounded-lg transition-colors cursor-pointer" title="Reset mật khẩu">
                                    <i class="ri-lock-password-line"></i>
                                </button>                                                
                                <button data-lock-user class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Khóa tài khoản">
                                    <i class="ri-forbid-line"></i>
                                </button>                                                    
                                <button data-delete-user class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Xóa">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </div>                      
                        </td>
                    </tr>
                    <tr data-status="locked" class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-sm font-semibold text-blue-600">L</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Lê Văn Cường</p>
                                    <p class="text-xs text-gray-500">
                                        ID: 
                                        3
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-900">levanc@gmail.com</p>
                            <p class="text-xs text-gray-500">0901234567</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap bg-red-100 text-red-800">Bị khóa</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">10/01/2024</td>
                        <td class="px-6 py-4 text-sm text-gray-900">19/01/2024 16:45</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <button data-open-edit-modal class="w-8 h-8 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer" title="Chỉnh sửa">
                                    <i class="ri-edit-line"></i>
                                </button>
                                <button data-reset-password class="w-8 h-8 flex items-center justify-center text-orange-600 hover:bg-orange-50 rounded-lg transition-colors cursor-pointer" title="Reset mật khẩu">
                                    <i class="ri-lock-password-line"></i>
                                </button>                                                
                                <button data-unlock-user class="w-8 h-8 flex items-center justify-center text-green-600 hover:bg-green-50 rounded-lg transition-colors cursor-pointer" title="Mở khóa">
                                    <i class="ri-check-line"></i>
                                </button>                                                    
                                <button data-delete-user class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Xóa">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </div>                      
                        </td>
                    </tr>
                    <tr data-status="active" class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-sm font-semibold text-blue-600">P</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Phạm Thị D</p>
                                    <p class="text-xs text-gray-500">
                                        ID: 
                                        4
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-900">phamthid@gmail.com</p>
                            <p class="text-xs text-gray-500">0901234567</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap bg-green-100 text-green-800">Hoạt động</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">22/01/2024</td>
                        <td class="px-6 py-4 text-sm text-gray-900">20/01/2024 9:20</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <button data-open-edit-modal class="w-8 h-8 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer" title="Chỉnh sửa">
                                    <i class="ri-edit-line"></i>
                                </button>
                                <button data-reset-password class="w-8 h-8 flex items-center justify-center text-orange-600 hover:bg-orange-50 rounded-lg transition-colors cursor-pointer" title="Reset mật khẩu">
                                    <i class="ri-lock-password-line"></i>
                                </button>                                                
                                <button data-lock-user class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Khóa tài khoản">
                                    <i class="ri-forbid-line"></i>
                                </button>                                                    
                                <button data-delete-user class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Xóa">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </div>                      
                        </td>
                    </tr>
                    <tr data-status="active" class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-sm font-semibold text-blue-600">H</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Hoàng Văn E</p>
                                    <p class="text-xs text-gray-500">
                                        ID: 
                                        5
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-900">hoangvane@gmail.com</p>
                            <p class="text-xs text-gray-500">0901234567</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap bg-green-100 text-green-800">Hoạt động</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">05/01/2024</td>
                        <td class="px-6 py-4 text-sm text-gray-900">20/01/2024 11:00</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <button data-open-edit-modal class="w-8 h-8 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer" title="Chỉnh sửa">
                                    <i class="ri-edit-line"></i>
                                </button>
                                <button data-reset-password class="w-8 h-8 flex items-center justify-center text-orange-600 hover:bg-orange-50 rounded-lg transition-colors cursor-pointer" title="Reset mật khẩu">
                                    <i class="ri-lock-password-line"></i>
                                </button>                                                
                                <button data-lock-user class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Khóa tài khoản">
                                    <i class="ri-forbid-line"></i>
                                </button>                                                    
                                <button data-delete-user class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Xóa">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </div>                      
                        </td>
                    </tr>
                </tbody> -->
                <tbody id="usersTableBody" class="divide-y divide-gray-200">
                    @foreach($users as $u)
                    <tr data-status="{{ $u->is_active ? 'active':'locked' }}" class="hover:bg-gray-50">

                        {{-- USER --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div
                                    class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-sm font-semibold text-blue-600">
                                        {{ strtoupper(substr($u->name,0,1)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $u->name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        ID: {{ $u->id }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        {{-- CONTACT --}}
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-900">{{ $u->email }}</p>
                            <p class="text-xs text-gray-500">{{ $u->phone }}</p>
                        </td>

                        {{-- STATUS --}}
                        <td class="px-6 py-4">
                            @if($u->is_active)
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Hoạt động
                            </span>
                            @else
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Bị khóa
                            </span>
                            @endif
                        </td>

                        {{-- CREATED --}}
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ $u->created_at?->format('d/m/Y') }}
                        </td>

                        {{-- LAST LOGIN --}}
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ $u->last_login_at ? $u->last_login_at->format('d/m/Y') : 'Chưa đăng nhập' }}
                        </td>

                        {{-- ACTION --}}
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end space-x-2">
                                {{-- EDIT --}}
                                <button
                                    data-open-edit-modal
                                    data-user-id="{{ $u->id }}"
                                    data-user-name="{{ $u->name }}"
                                    data-user-email="{{ $u->email }}"
                                    data-user-phone="{{ $u->phone }}"
                                    class="w-8 h-8 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-lg"
                                    title="Chỉnh sửa">

                                    <i class="ri-edit-line"></i>
                                </button>

                                {{-- RESET --}}
                                <a href="{{ route('admin.users.reset',$u->id) }}"
                                    class="w-8 h-8 flex items-center justify-center text-orange-600 hover:bg-orange-50 rounded-lg">
                                    <i class="ri-lock-password-line"></i>
                                </a>

                                {{-- LOCK / UNLOCK --}}
                                <a href="{{ route('admin.users.toggle',$u->id) }}"
                                    class="w-8 h-8 flex items-center justify-center
                                        {{ $u->is_active ? 'text-red-600 hover:bg-red-50':'text-green-600 hover:bg-green-50' }}
                                        rounded-lg">

                                    <i class="{{ $u->is_active ? 'ri-forbid-line':'ri-check-line' }}"></i>

                                </a>

                                {{-- DELETE --}}
                                <a href="{{ route('admin.users.delete',$u->id) }}"
                                    onclick="return confirm('Xác nhận xóa user này?')"
                                    class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg">
                                    <i class="ri-delete-bin-line"></i>
                                </a>

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="addUserModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 hidden">

    <form action="{{ route('admin.users.store') }}" method="POST"
        class="bg-white rounded-lg shadow-xl max-w-md w-full">
        @csrf
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Thêm người dùng mới</h3>

            <button type="button" id="closeModalBtn"
                class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 rounded-lg transition-colors cursor-pointer">
                <i class="ri-close-line text-xl text-gray-600"></i>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Họ và tên</label>
                <input name="name" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                    placeholder="Nhập họ và tên" type="text">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input name="email" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                    placeholder="Nhập email" type="email">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                <input name="phone"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                    placeholder="Nhập số điện thoại" type="tel">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu</label>
                <input name="password" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                    placeholder="Nhập mật khẩu" type="password">
            </div>
        </div>
        <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
            <button type="button" id="cancelBtn"
                class="px-4 py-2 text-gray-700 hover:bg-gray-100
                    rounded-lg transition-colors cursor-pointer whitespace-nowrap">
                Hủy
            </button>
            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg
                    hover:bg-blue-700 transition-colors cursor-pointer whitespace-nowrap">
                Thêm người dùng
            </button>
        </div>

    </form>
</div>

<div id="editUserModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 hidden">
    <form id="editForm" method="POST"
        class="bg-white rounded-lg shadow-xl max-w-md w-full">
        @csrf
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Chỉnh sửa thông tin</h3>

            <button type="button" id="closeEditModalBtn"
                class="w-8 h-8 flex items-center justify-center
                    hover:bg-gray-100 rounded-lg transition-colors cursor-pointer">
                <i class="ri-close-line text-xl text-gray-600"></i>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Họ và tên</label>
                <input id="edit_name" name="name" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                    type="text">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input id="edit_email" name="email" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                    type="email">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                <input id="edit_phone" name="phone"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                    type="tel">
            </div>
        </div>
        <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
            <button type="button" id="cancelEditBtn"
                class="px-4 py-2 text-gray-700 hover:bg-gray-100
                    rounded-lg transition-colors cursor-pointer whitespace-nowrap">
                Hủy
            </button>
            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg
                    hover:bg-blue-700 transition-colors cursor-pointer whitespace-nowrap">
                Lưu thay đổi
            </button>
        </div>

    </form>
</div>

@endsection