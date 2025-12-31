@php
use Illuminate\Support\Str;

$user = Auth::user();
$shortName = $user
? Str::of($user->name)->trim()->explode(' ')->last()
: '';
@endphp

@extends('layouts.mold-settings-admin')

@section('content')
<div class="space-y-6">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Cài đặt hệ thống</h1>
        <p class="text-sm text-gray-600 mt-1">Quản lý các thiết lập và cấu hình hệ thống</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Cài đặt chung</h2>
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tên hệ thống</label>
                    <input
                        name="system_name"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                        type="text"
                        value="{{ old('system_name', $system_name) }}"
                        required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email quản trị</label>
                    <input
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-sm cursor-not-allowed"
                        type="email"
                        value="{{ $adminEmail }}"
                        disabled>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mô tả hệ thống</label>
                    <textarea
                        name="system_description"
                        rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">{{ old('system_description', $system_description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Múi giờ</label>
                    <select name="timezone" class="w-full px-3 py-2 border rounded-lg text-sm">
                        <option value="Asia/Ho_Chi_Minh" @selected($timezone=='Asia/Ho_Chi_Minh' )>Việt Nam (GMT+7)</option>
                        <option value="Asia/Bangkok" @selected($timezone=='Asia/Bangkok' )>Bangkok</option>
                        <option value="Asia/Singapore" @selected($timezone=='Asia/Singapore' )>Singapore</option>
                        <option value="Asia/Tokyo" @selected($timezone=='Asia/Tokyo' )>Tokyo</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Định dạng ngày</label>
                    <select name="date_format" class="w-full px-3 py-2 border rounded-lg text-sm">
                        <option value="DD/MM/YYYY" @selected($date_format=='DD/MM/YYYY' )>DD/MM/YYYY</option>
                        <option value="MM/DD/YYYY" @selected($date_format=='MM/DD/YYYY' )>MM/DD/YYYY</option>
                        <option value="YYYY-MM-DD" @selected($date_format=='YYYY-MM-DD' )>YYYY-MM-DD</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Định dạng giờ</label>
                    <select name="time_format" class="w-full px-3 py-2 border rounded-lg text-sm">
                        <option value="24h" @selected($time_format=='24h' )>24 giờ</option>
                        <option value="12h" @selected($time_format=='12h' )>12 giờ</option>
                    </select>
                </div>
            </div>
            <div class="mt-6 flex justify-end">
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Lưu cài đặt
                </button>
            </div>
        </form>

    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Gửi thông báo đến người dùng</h2>
                <p class="text-sm text-gray-600 mt-1">Gửi thông báo hệ thống đến người dùng</p>
            </div>
            <button id="openNotifyModal" class="flex items-center space-x-2 px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors cursor-pointer whitespace-nowrap" fdprocessedid="vv6fmu">
                <i class="ri-send-plane-fill"></i>
                <span>Gửi thông báo</span>
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="ri-information-line text-2xl text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($totalSent) }}</p>
                        <p class="text-sm text-gray-600">Thông báo đã gửi</p>
                    </div>
                </div>
            </div>
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="ri-checkbox-circle-line text-2xl text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($totalReceived) }}</p>
                        <p class="text-sm text-gray-600">Nhận được</p>
                    </div>
                </div>
            </div>
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="ri-time-line text-2xl text-yellow-600"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($totalRead) }}</p>
                        <p class="text-sm text-gray-600">Đã đọc</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Trạng thái công việc</h2>
            <button id="openAddStatus" class="flex items-center space-x-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors cursor-pointer whitespace-nowrap" fdprocessedid="7tuoto">
                <i class="ri-add-line"></i>
                <span>Thêm trạng thái</span>
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($statuses as $status)
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <span
                                class="px-3 py-1 rounded-full text-sm font-medium whitespace-nowrap
                                bg-{{ $status->color }}-100 text-{{ $status->color }}-800">
                                {{ $status->name }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600">
                            {{ $status->description }}
                        </p>
                    </div>

                    <div class="flex items-center space-x-2 ml-4">
                        <button
                            class="edit-status-btn w-8 h-8 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer"
                            data-id="{{ $status->id }}"
                            data-name="{{ $status->name }}"
                            data-color="{{ $status->color }}"
                            data-desc="{{ $status->description }}">
                            <i class="ri-edit-line"></i>
                        </button>

                        {{-- Nút xóa giả (thay thế cho Form xóa cũ) --}}
                        <button type="button"
                            onclick="alert('Tính năng xóa đang được bảo trì để đảm bảo an toàn dữ liệu.')"
                            class="w-8 h-8 flex items-center justify-center text-gray-400 hover:bg-gray-100 rounded-lg cursor-not-allowed">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Mức độ ưu tiên</h2>
            <button id="openAddLevel" class="flex items-center space-x-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors cursor-pointer whitespace-nowrap" fdprocessedid="7tuoto">
                <i class="ri-add-line"></i>
                <span>Thêm mức độ</span>
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($levels as $level)
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                bg-{{ $level->color }}-100 text-{{ $level->color }}-800">
                                {{ $level->name }}
                            </span>
                            <span class="text-xs text-gray-500">
                                Cấp {{ $level->level }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2 ml-4">
                        <button
                            class="edit-level-btn w-8 h-8 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer"
                            data-id="{{ $level->id }}"
                            data-name="{{ $level->name }}"
                            data-color="{{ $level->color }}"
                            data-level="{{ $level->level }}">
                            <i class="ri-edit-line"></i>
                        </button>

                        {{-- Nút xóa giả (thay thế cho Form xóa cũ) --}}
                        <button type="button"
                            onclick="alert('Tính năng xóa đang được bảo trì để đảm bảo an toàn dữ liệu.')"
                            class="w-8 h-8 flex items-center justify-center text-gray-400 hover:bg-gray-100 rounded-lg cursor-not-allowed">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Chế độ bảo trì</h2>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Thông báo bảo trì</label>
                <textarea id="maintenanceMessage" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" placeholder="Nhập thông báo hiển thị khi hệ thống bảo trì">Hệ thống đang bảo trì. Vui lòng quay lại sau.</textarea>
            </div>

            @php
            $isMaintenance = \App\Models\Admin\SystemSetting::getValue('is_maintenance', '0');
            @endphp

            <button id="toggleMaintenanceBtn"
                class="w-full px-4 py-3 rounded-lg transition-colors cursor-pointer whitespace-nowrap
                {{ $isMaintenance == '1' ? 'bg-green-600 hover:bg-green-700' : 'bg-orange-600 hover:bg-orange-700' }}">
                {{ $isMaintenance == '1' ? 'Tắt chế độ bảo trì' : 'Bật chế độ bảo trì' }}
            </button>
        </div>
    </div>
</div>

<div id="addStatusModal"
    class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            Thêm trạng thái mới
        </h3>

        {{-- FORM --}}
        <form method="POST" action="{{ route('admin.statuses.store') }}">
            @csrf
            <div class="space-y-4">
                {{-- TÊN --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tên trạng thái
                    </label>
                    <input
                        name="name"
                        type="text"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                            focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                        placeholder="Nhập tên trạng thái">
                </div>

                {{-- MÀU --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Màu sắc
                    </label>
                    <select
                        name="color"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                            focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm cursor-pointer">
                        <option value="gray">Xám</option>
                        <option value="blue">Xanh dương</option>
                        <option value="yellow">Vàng</option>
                        <option value="green">Xanh lá</option>
                        <option value="orange">Cam</option>
                        <option value="red">Đỏ</option>
                        <option value="purple">Tím</option>
                    </select>
                </div>

                {{-- MÔ TẢ --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Mô tả
                    </label>
                    <textarea
                        name="description"
                        rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                            focus:outline-none focus:ring-2 focus:ring-blue-500
                            text-sm resize-none"
                        placeholder="Nhập mô tả"></textarea>
                </div>
            </div>

            {{-- BUTTON --}}
            <div class="flex items-center justify-end space-x-3 mt-6">
                <button
                    type="button"
                    data-close-status-add
                    class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                    Hủy
                </button>

                <!--
                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg
                        hover:bg-blue-700 transition-colors">
                    Thêm mới
                </button>-->

                <button
                    type="button" {{-- Đổi từ submit sang button --}}
                    onclick="alert('Tính năng này đang được bảo trì để đồng bộ hóa hệ thống (do liên quan đến cấu trúc dữ liệu Enum của người dùng).')"
                    class="px-4 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed ">
                    Thêm mới
                </button>
            </div>
        </form>
    </div>
</div>

<div id="editStatusModal"
    class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            Chỉnh sửa trạng thái
        </h3>

        {{-- FORM --}}
        <form id="editStatusForm" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                {{-- TÊN --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tên trạng thái
                    </label>
                    <input
                        id="editStatusName"
                        name="name"
                        type="text"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                            focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                </div>

                {{-- MÀU --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Màu sắc
                    </label>
                    <select
                        id="editStatusColor"
                        name="color"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                            focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm cursor-pointer">
                        <option value="gray">Xám</option>
                        <option value="blue">Xanh dương</option>
                        <option value="yellow">Vàng</option>
                        <option value="green">Xanh lá</option>
                        <option value="orange">Cam</option>
                        <option value="red">Đỏ</option>
                        <option value="purple">Tím</option>
                    </select>
                </div>

                {{-- MÔ TẢ --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Mô tả
                    </label>
                    <textarea
                        id="editStatusDesc"
                        name="description"
                        rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                            focus:outline-none focus:ring-2 focus:ring-blue-500
                            text-sm resize-none"></textarea>
                </div>
            </div>

            {{-- BUTTON --}}
            <div class="flex items-center justify-end space-x-3 mt-6">
                <button
                    type="button"
                    data-close-status-edit
                    class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                    Hủy
                </button>

                <!--
                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg
                        hover:bg-blue-700 transition-colors">
                    Lưu thay đổi
                </button>-->

                <button
                    type="button" {{-- Đổi từ submit sang button --}}
                    onclick="alert('Hệ thống đang bảo trì đồng bộ.')"
                    class="px-4 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed ">
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ADD LEVEL MODAL -->
<div id="addLevelModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Thêm mức độ ưu tiên mới</h3>

        <!-- FORM POST -->
        <form method="POST" action="{{ route('admin.levels.store') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tên mức độ</label>
                    <input name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" placeholder="Nhập tên mức độ" type="text" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Màu sắc</label>
                    <select name="color" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm cursor-pointer" required>
                        <option value="gray">Xám</option>
                        <option value="blue">Xanh dương</option>
                        <option value="yellow">Vàng</option>
                        <option value="green">Xanh lá</option>
                        <option value="orange">Cam</option>
                        <option value="red">Đỏ</option>
                        <option value="purple">Tím</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cấp độ</label>
                    <input name="level" min="1" max="10" value="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" type="number" required>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 mt-6">
                <button type="button" data-close-level-add class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors cursor-pointer whitespace-nowrap">Hủy</button>
                <!--<button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors cursor-pointer whitespace-nowrap">Thêm mới</button>-->

                <button
                    type="button" {{-- Đổi từ submit sang button --}}
                    onclick="alert('Tính năng này đang được bảo trì để đồng bộ hóa hệ thống (do liên quan đến cấu trúc dữ liệu Enum của người dùng).')"
                    class="px-4 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed ">
                    Thêm mới
                </button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT LEVEL MODAL -->
<div id="editLevelModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Chỉnh sửa mức độ ưu tiên</h3>

        <!-- FORM POST -->
        <form id="editLevelForm" method="POST">
            @csrf
            @method('PUT') <!-- dùng PUT để update -->

            <input type="hidden" name="id" id="editLevelId">

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tên mức độ</label>
                    <input name="name" id="editLevelName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" type="text" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Màu sắc</label>
                    <select name="color" id="editLevelColor" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm cursor-pointer" required>
                        <option value="gray">Xám</option>
                        <option value="blue">Xanh dương</option>
                        <option value="yellow">Vàng</option>
                        <option value="green">Xanh lá</option>
                        <option value="orange">Cam</option>
                        <option value="red">Đỏ</option>
                        <option value="purple">Tím</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cấp độ</label>
                    <input name="level" id="editLevel" min="1" max="10" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" type="number" required>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 mt-6">
                <button type="button" data-close-level-edit class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors cursor-pointer whitespace-nowrap">Hủy</button>
                <!--<button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors cursor-pointer whitespace-nowrap">Lưu thay đổi</button>-->
                <button
                    type="button" {{-- Đổi từ submit sang button --}}
                    onclick="alert('Hệ thống đang bảo trì đồng bộ.')"
                    class="px-4 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed ">
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
</div>

<div id="notifyModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">

        <!-- HEADER -->
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-xl font-semibold text-gray-900">Gửi thông báo mới</h3>
            <button id="closeNotifyModal"
                class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 rounded-lg">
                <i class="ri-close-line text-xl text-gray-600"></i>
            </button>
        </div>

        <!-- FORM -->
        <form method="POST" action="{{ route('admin.notifications.send') }}">
            @csrf

            <div class="p-6 space-y-4">

                <!-- LOẠI THÔNG BÁO -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Loại thông báo
                    </label>
                    <select name="type" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-teal-500 text-sm">
                        <option value="success">Thành công</option>
                        <option value="warning">Cảnh báo</option>
                        <option value="error">Lỗi</option>
                    </select>
                </div>

                <!-- NGƯỜI NHẬN -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Người nhận
                    </label>
                    <select name="target" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-teal-500 text-sm">
                        <option value="all">Tất cả người dùng</option>
                        <option value="active">Người dùng đang hoạt động</option>
                        <option value="inactive">Người dùng không hoạt động</option>
                    </select>
                </div>

                <!-- TIÊU ĐỀ -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tiêu đề thông báo
                    </label>
                    <input
                        name="title"
                        type="text"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-teal-500 text-sm"
                        placeholder="Nhập tiêu đề thông báo">
                </div>

                <!-- NỘI DUNG -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nội dung thông báo
                    </label>
                    <textarea
                        name="message"
                        rows="5"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-teal-500 text-sm resize-none"
                        placeholder="Nhập nội dung thông báo"></textarea>
                </div>

                <!-- NOTE -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                    <p class="text-xs text-blue-800">
                        <i class="ri-information-line mr-1"></i>
                        Thông báo sẽ được gửi ngay lập tức đến người dùng được chọn.
                    </p>
                </div>
            </div>

            <!-- FOOTER -->
            <div class="p-6 border-t border-gray-200 flex justify-end space-x-3">
                <button type="button" id="cancelNotifyModal"
                    class="px-6 py-2.5 border border-gray-300 text-gray-700 text-sm rounded-lg hover:bg-gray-50">
                    Hủy
                </button>
                <button type="submit"
                    class="px-6 py-2.5 bg-teal-600 text-white text-sm rounded-lg hover:bg-teal-700">
                    <i class="ri-send-plane-fill mr-2"></i>
                    Gửi thông báo
                </button>
            </div>
        </form>
    </div>
</div>
@endsection