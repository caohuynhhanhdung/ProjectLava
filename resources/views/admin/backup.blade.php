@php
    use Illuminate\Support\Str;

    $user = Auth::user();
    $shortName = $user
        ? Str::of($user->name)->trim()->explode(' ')->last()
        : '';
@endphp

@extends('layouts.mold-backup-admin')

@section('content')

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Sao lưu dữ liệu</h1>
            <p class="text-sm text-gray-600 mt-1">Quản lý sao lưu và khôi phục dữ liệu hệ thống</p>
        </div>
        <form action="{{ route('admin.backup.run') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center space-x-2 px-4 py-2 rounded-lg transition-colors cursor-pointer whitespace-nowrap bg-blue-600 text-white hover:bg-blue-700" fdprocessedid="tpp5qi">
                <i class="ri-save-line"></i>
                <span>Tạo sao lưu ngay</span>
            </button>       
        </form>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Tổng số bản sao lưu</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $total }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="ri-database-2-line text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Sao lưu thành công</p>
                    <p class="text-3xl font-bold text-green-600">{{ $success }}</p>
                </div>
                <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                    <i class="ri-checkbox-circle-line text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Sao lưu thất bại</p>
                    <p class="text-3xl font-bold text-red-600">{{ $failed }}</p>
                </div>
                <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center">
                    <i class="ri-close-circle-line text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Dung lượng sử dụng</p>
                    <p class="text-3xl font-bold text-purple-600">{{ number_format($usedSize/1024/1024/1024,2) }} GB</p>
                </div>
                <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center">
                    <i class="ri-hard-drive-line text-2xl text-white"></i>
                </div>
            </div>
        </div>
    </div>
    
    <form id="backupSettings">
        @csrf
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Cài đặt sao lưu tự động</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- ENABLE AUTO -->
                <div>
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox"
                            name="settings[auto_backup]"
                            value="1"
                            class="w-5 h-5 text-blue-600 rounded focus:ring-2 focus:ring-blue-500"
                            {{ ($settings['auto_backup'] ?? '') == '1' ? 'checked' : '' }}>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Bật sao lưu tự động</p>
                            <p class="text-xs text-gray-500">
                                Tự động sao lưu dữ liệu theo lịch định kỳ
                            </p>
                        </div>
                    </label>
                </div>

                <!-- FREQUENCY -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tần suất sao lưu
                    </label>

                    <select name="settings[frequency]"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">

                        <option value="daily"
                            {{ ($settings['frequency'] ?? '')=='daily'?'selected':'' }}>
                            Hàng ngày
                        </option>

                        <option value="weekly"
                            {{ ($settings['frequency'] ?? '')=='weekly'?'selected':'' }}>
                            Hàng tuần
                        </option>

                        <option value="monthly"
                            {{ ($settings['frequency'] ?? '')=='monthly'?'selected':'' }}>
                            Hàng tháng
                        </option>
                    </select>
                </div>

                <!-- TIME -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Thời gian sao lưu
                    </label>

                    <input type="time"
                        name="settings[time]"
                        value="{{ $settings['time'] ?? '02:00' }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                </div>

                <!-- RETENTION -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Lưu trữ bản sao lưu
                    </label>

                    <select name="settings[retention]"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">

                        @foreach([7,14,30,60,90] as $d)
                            <option value="{{ $d }}"
                            {{ ($settings['retention'] ?? '7')==$d?'selected':'' }}>
                                {{ $d }} ngày
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="mt-6 flex justify-end">
                <button data-action="save-settings"
                        type="button"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Lưu cài đặt
                </button>
            </div>
        </div>
    </form>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Danh sách bản sao lưu</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tên bản sao lưu</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Loại</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Kích thước</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Ngày tạo</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">Thao tác</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @foreach($logs as $log)
                    <tr class="hover:bg-gray-50">

                        {{-- TÊN FILE --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="ri-file-zip-line text-xl text-blue-600"></i>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $log->file_name }}
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($log->backup_time)->format('H:i') }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        {{-- LOẠI --}}
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $log->type == 'auto'
                                    ? 'bg-purple-100 text-purple-800'
                                    : 'bg-blue-100 text-blue-800' }}">
                                {{ $log->type == 'auto' ? 'Tự động' : 'Thủ công' }}
                            </span>
                        </td>

                        {{-- DUNG LƯỢNG --}}
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ number_format($log->file_size / 1024 / 1024, 2) }} MB
                        </td>

                        {{-- NGÀY --}}
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ \Carbon\Carbon::parse($log->backup_time)->format('d/m/Y') }}
                        </td>

                        {{-- TRẠNG THÁI --}}
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $log->status == 'success'
                                    ? 'bg-green-100 text-green-800'
                                    : 'bg-red-100 text-red-800' }}">
                                {{ $log->status == 'success' ? 'Thành công' : 'Thất bại' }}
                            </span>
                        </td>

                        {{-- THAO TÁC --}}
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">

                                {{-- ✅ CHỈ HIỆN KHI BACKUP THÀNH CÔNG --}}
                                @if($log->status === 'success')

                                    {{-- RESTORE --}}
                                    <button
                                        data-action="restore"
                                        data-id="{{ $log->id }}"
                                        class="w-8 h-8 flex items-center justify-center text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                        title="Khôi phục">
                                        <i class="ri-refresh-line"></i>
                                    </button>

                                    {{-- DOWNLOAD --}}
                                    <a
                                        href="{{ route('admin.backup.download', $log->id) }}"
                                        class="w-8 h-8 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                        title="Tải xuống">
                                        <i class="ri-download-line"></i>
                                    </a>

                                @endif

                                {{-- DELETE (LUÔN LUÔN CÓ) --}}
                                <button
                                    data-action="delete"
                                    data-id="{{ $log->id }}"
                                    class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                    title="Xóa">
                                    <i class="ri-delete-bin-line"></i>
                                </button>

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div> 

@endsection
