@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.mold-profile-admin')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-start justify-between">
            <div class="flex items-center space-x-6">
                <div class="relative">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}"
                            class="w-24 h-24 rounded-full object-cover user-avatar">
                    @else
                        <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-3xl font-bold text-white">AD</span>
                        </div>
                    @endif

                    <form id="avatarForm" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="avatar" id="avatarInput" class="hidden" accept="image/*">
                    </form>

                    <button onclick="document.getElementById('avatarInput').click()"
                            class="absolute bottom-0 right-0 w-8 h-8 bg-white border-2 border-gray-200 rounded-full flex items-center justify-center hover:bg-gray-50 transition-colors">
                        <i class="ri-camera-line text-gray-600"></i>
                    </button>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                    <p class="text-sm text-gray-500 mt-1">Quản trị viên</p>
                    <div class="flex items-center space-x-4 mt-3">
                        <div class="flex items-center space-x-2">
                            <i class="ri-mail-line text-gray-400"></i>
                            <span class="text-sm text-gray-600">{{ $user->email }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="ri-phone-line text-gray-400"></i>
                            <span class="text-sm text-gray-600">{{ $user->phone }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <button data-open-edit-modal class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors cursor-pointer whitespace-nowrap" fdprocessedid="6lsotj">
                <i class="ri-edit-line mr-2"></i>
                Chỉnh sửa
            </button>
        </div>
    </div>

    <div id="profileData" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-6">Thông tin cá nhân</h2>
        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Họ và tên</label>
                <div data-field="name" class="px-4 py-3 bg-gray-50 rounded-lg text-sm text-gray-900">{{ $user->name }}</div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <div data-field="email" class="px-4 py-3 bg-gray-50 rounded-lg text-sm text-gray-900">{{ $user->email }}</div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại</label>
                <div data-field="phone" class="px-4 py-3 bg-gray-50 rounded-lg text-sm text-gray-900">{{ $user->phone }}</div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Vai trò</label>
                <div class="px-4 py-3 bg-gray-50 rounded-lg text-sm text-gray-900">Quản trị viên</div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Ngày tham gia</label>
                <div class="px-4 py-3 bg-gray-50 rounded-lg text-sm text-gray-900">{{ $user->created_at->format('d/m/Y') }}</div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-gray-900">Bảo mật tài khoản</h2>
            <button data-open-password-modal class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors cursor-pointer whitespace-nowrap" fdprocessedid="u6asv4">
                <i class="ri-lock-password-line mr-2"></i>
                Đổi mật khẩu
            </button>
        </div>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="ri-shield-check-line text-xl text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Xác thực hai yếu tố</p>
                        <p class="text-xs text-gray-500">Bảo vệ tài khoản với lớp bảo mật bổ sung</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input class="sr-only peer" type="checkbox" checked>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                </label>
            </div>
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="ri-notification-3-line text-xl text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Thông báo đăng nhập</p>
                        <p class="text-xs text-gray-500">Nhận thông báo khi có đăng nhập mới</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input class="sr-only peer" type="checkbox" checked>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-6">
            Lịch sử hoạt động gần đây
        </h2>

        <div class="space-y-4">
            @forelse($activities as $item)
                <div class="flex items-center justify-between p-4 hover:bg-gray-50 rounded-lg transition-colors">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-{{ $item->color }}-100 rounded-lg flex items-center justify-center">
                            <i class="{{ $item->icon }} text-xl text-{{ $item->color }}-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">
                                {{ $item->action }}
                            </p>
                            <!-- <p class="text-xs text-gray-500">
                                {{ Str::limit($item->device, 40) }}
                            </p> -->
                        </div>
                    </div>
                    <span class="text-xs text-gray-500">
                        {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-gray-500">Chưa có hoạt động nào</p>
            @endforelse
        </div>
    </div>
</div> 

<div id="editModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-semibold text-gray-900">Chỉnh sửa thông tin</h3>
                <button data-close-modal class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 rounded-lg transition-colors cursor-pointer" fdprocessedid="aw9kvj">
                    <i class="ri-close-line text-xl text-gray-600"></i>
                </button>
            </div>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Họ và tên</label>
                <input data-edit-input="name" class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" type="text" fdprocessedid="033pn7">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input data-edit-input="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" type="text" fdprocessedid="033pn7">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại</label>
                <input data-edit-input="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" type="text" fdprocessedid="033pn7">
            </div>
        </div>
        <div class="p-6 border-t border-gray-200 flex justify-end space-x-3">
            <button data-close-modal class="px-6 py-2.5 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors cursor-pointer whitespace-nowrap" fdprocessedid="s2ctzr">Hủy</button>
            <button data-save-modal class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors cursor-pointer whitespace-nowrap" fdprocessedid="n02thm">Lưu thay đổi</button>
        </div>
    </div>
</div>

<div id="passwordModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-semibold text-gray-900">Đổi mật khẩu</h3>
                <button data-close-modal class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 rounded-lg transition-colors cursor-pointer" fdprocessedid="e190c7">
                    <i class="ri-close-line text-xl text-gray-600"></i>
                </button>
            </div>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu hiện tại</label>
                <input name="current_password" class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Nhập mật khẩu hiện tại" type="password" value fdprocessedid="9dotw6">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu mới</label>
                <input name="new_password" class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Nhập mật khẩu mới" type="password" value fdprocessedid="9dotw6">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Xác nhận mật khẩu mới</label>
                <input name="new_password_confirmation" class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Nhập lại mật khẩu mới" type="password" value fdprocessedid="9dotw6">
            </div>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                <p class="text-xs text-blue-800">
                    <i class="ri-information-line mr-1"></i>
                    Mật khẩu phải có ít nhất 6 ký tự, bao gồm chữ hoa, chữ thường và số
                </p>
            </div>
        </div>
        <div class="p-6 border-t border-gray-200 flex justify-end space-x-3">
            <button data-close-modal class="px-6 py-2.5 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors cursor-pointer whitespace-nowrap" fdprocessedid="2bta6q">Hủy</button>
            <button data-save-password class="px-6 py-2.5 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors cursor-pointer whitespace-nowrap" fdprocessedid="4s331b">Đổi mật khẩu</button>
        </div>
    </div>
</div>

@endsection
