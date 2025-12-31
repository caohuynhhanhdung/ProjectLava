@php
    use Illuminate\Support\Str;

    $user = Auth::user();
    $shortName = $user
        ? Str::of($user->name)->trim()->explode(' ')->last()
        : '';
@endphp

@extends('layouts.mold-dashboard-admin')

@section('content')

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Tổng quan hệ thống</h1>
        <p class="text-sm text-gray-600 mt-1">
            Chào mừng quay trở lại! Đây là tổng quan về hệ thống của bạn.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <a class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow cursor-pointer"
           href="{{ route('admin.users') }}">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Tổng số người dùng</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($totalUsers) }}</p>
                </div>

                <div class="bg-blue-500 w-12 h-12 rounded-lg flex items-center justify-center">
                    <i class="ri-user-line text-2xl text-white"></i>
                </div>
            </div>
        </a>

        <a class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow cursor-pointer"
           href="{{ route('admin.users') }}">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Người dùng hoạt động</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($activeUsers) }}</p>
                </div>

                <div class="bg-green-500 w-12 h-12 rounded-lg flex items-center justify-center">
                    <i class="ri-user-star-line text-2xl text-white"></i>
                </div>
            </div>
        </a>

        <a class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow cursor-pointer"
           href="{{ route('admin.users') }}">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Tài khoản bị khóa</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($lockedUsers) }}</p>
                </div>

                <div class="bg-red-500 w-12 h-12 rounded-lg flex items-center justify-center">
                    <i class="ri-user-forbid-line text-2xl text-white"></i>
                </div>
            </div>
        </a>

        <a class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow cursor-pointer"
           href="{{ route('admin.errors') }}">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Lỗi hệ thống</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($systemErrors) }}</p>
                </div>

                <div class="bg-orange-500 w-12 h-12 rounded-lg flex items-center justify-center">
                    <i class="ri-error-warning-line text-2xl text-white"></i>
                </div>
            </div>
        </a>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Thao tác nhanh</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 hover:shadow-md transition-shadow cursor-pointer" href="{{ route('admin.users') }}">
                <div class="bg-blue-50 text-blue-600 w-10 h-10 rounded-lg flex items-center justify-center mb-3">
                    <i class="ri-user-settings-line text-xl">
                        
                    </i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-1">Quản lý người dùng</h3>
                <p class="text-sm text-gray-600">Xem và quản lý tài khoản người dùng</p>
            </a>
            <a class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 hover:shadow-md transition-shadow cursor-pointer" href="{{ route('admin.backup') }}">
                <div class="bg-green-50 text-green-600 w-10 h-10 rounded-lg flex items-center justify-center mb-3">
                    <i class="ri-database-2-line text-xl">
                        
                    </i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-1">Sao lưu dữ liệu</h3>
                <p class="text-sm text-gray-600">Tạo bản sao lưu hệ thống</p>
            </a>
            <a class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 hover:shadow-md transition-shadow cursor-pointer" href="{{ route('admin.reports') }}">
                <div class="bg-purple-50 text-purple-600 w-10 h-10 rounded-lg flex items-center justify-center mb-3">
                    <i class="ri-bar-chart-box-line text-xl">
                        
                    </i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-1">Báo cáo thống kê</h3>
                <p class="text-sm text-gray-600">Xem báo cáo và phân tích dữ liệu</p>
            </a>
            <a class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 hover:shadow-md transition-shadow cursor-pointer" href="{{ route('admin.errors') }}">
                <div class="bg-red-50 text-red-600 w-10 h-10 rounded-lg flex items-center justify-center mb-3">
                    <i class="ri-bug-line text-xl">
                        
                    </i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-1">Báo lỗi hệ thống</h3>
                <p class="text-sm text-gray-600">Xem và xử lý lỗi hệ thống</p>
            </a>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Hoạt động gần đây</h2>
            <div class="space-y-4">
                @foreach ($activities as $act)
                    <div class="flex items-start space-x-3 pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                        <div class="text-{{ $act->color }}-600 w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="{{ $act->icon }} text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">{{ $act->user_name }}</p>
                            <p class="text-sm text-gray-600">{{ $act->action }}</p>
                        </div>
                        <span class="text-xs text-gray-500 whitespace-nowrap">{{ $act->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Thông tin hệ thống</h2>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Lần sao lưu cuối</p>
                    <p class="text-sm font-medium text-gray-900">
                        {{ $lastBackup? 
                            \Carbon\Carbon::parse($lastBackup->backup_time)->format('d/m/Y H:i')
                            : 'Chưa có sao lưu' }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Phiên bản hệ thống</p>
                    <p class="text-sm font-medium text-gray-900">v1.0.0</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Trạng thái hệ thống</p>
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                        <span class="text-sm font-medium text-green-600">Hoạt động bình thường</span>
                    </div>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Dung lượng sử dụng</p>
                    <div class="mt-2">
                        <div class="flex justify-between text-xs text-gray-600 mb-1">
                            <span>45.2 GB / 100 GB</span>
                            <span>45%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: 45%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
