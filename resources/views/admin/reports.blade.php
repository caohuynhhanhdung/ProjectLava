@php
    use Illuminate\Support\Str;

    $user = Auth::user();
    $shortName = $user
        ? Str::of($user->name)->trim()->explode(' ')->last()
        : '';
@endphp

@extends('layouts.mold-reports-admin')

@section('content')

<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Báo cáo thống kê</h1>
        <p class="text-sm text-gray-600 mt-1">Xem và tạo báo cáo thống kê hệ thống</p>
    </div>                      
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Tổng số người dùng</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($totalUsers ?? 0) }}</p>
                    <p class="text-xs text-green-600 mt-1">{{ ($growthPercent ?? 0) >= 0 ? '+' : '' }}{{ $growthPercent ?? 0 }}% so với tháng trước</p>
                </div>
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="ri-user-line text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Người dùng mới tháng này</p>
                    <p class="text-3xl font-bold text-green-600">{{ number_format($currentMonthUsers ?? 0) }}</p>
                    <p class="text-xs text-green-600 mt-1">{{ ($growthPercent ?? 0) >= 0 ? '+' : '' }}{{ $growthPercent ?? 0 }}% so với tháng trước</p>
                </div>
                <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                    <i class="ri-user-add-line text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Hoạt động hôm nay</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($activeToday ?? 0) }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ ($totalUsers ?? 0) > 0 ? round(($activeToday ?? 0) / ($totalUsers ?? 1) * 100, 1) : 0 }}% tổng người dùng</p>
                </div>
                <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center">
                    <i class="ri-user-star-line text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Tài khoản bị khóa</p>
                    <p class="text-3xl font-bold text-red-600">{{ number_format($blockedUsers ?? 0) }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ ($totalUsers ?? 0) > 0 ? round(($blockedUsers ?? 0) / ($totalUsers ?? 1) * 100, 1) : 0 }}% tổng người dùng</p>
                </div>
                <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center">
                    <i class="ri-user-forbid-line text-2xl text-white"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Tạo báo cáo mới</h2>
        <form id="reportForm" action="{{ route('admin.reports.generate') }}" method="POST">
            @csrf
            <input type="hidden" name="report_type" id="report_type">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

                {{-- Loại thời gian --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Loại thời gian</label>
                    <select name="time_range" id="time_range" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm cursor-pointer">
                        <option value="day" {{ old('time_range')=='day'?'selected':'' }}>Theo ngày</option>
                        <option value="week" {{ old('time_range')=='week'?'selected':'' }}>Theo tuần</option>
                        <option value="month" {{ old('time_range')=='month'?'selected':'' }}>Theo tháng</option>
                        <option value="quarter" {{ old('time_range')=='quarter'?'selected':'' }}>Theo quý</option>
                        <option value="year" {{ old('time_range')=='year'?'selected':'' }}>Theo năm</option>
                        <option value="custom" {{ old('time_range')=='custom'?'selected':'' }}>Tùy chỉnh</option>
                    </select>
                </div>

                {{-- Từ ngày --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Từ ngày</label>
                    <input name="start_date" type="date" value="{{ old('start_date') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                </div>

                {{-- Đến ngày --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Đến ngày</label>
                    <input name="end_date" type="date" value="{{ old('end_date') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                </div>

                {{-- Định dạng --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Định dạng</label>
                    <select name="format"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm cursor-pointer">
                        <option value="excel">Excel (.xlsx)</option>
                        <option value="pdf">PDF (.pdf)</option>
                        <option value="csv">CSV (.csv)</option>
                    </select>
                </div>

            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <button type="button"
                        data-action="create-report"
                        data-type="users"
                        class="flex items-center justify-center space-x-2 px-4 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    <i class="ri-user-line"></i>
                    <span>Báo cáo người dùng</span>
                </button>
                <button type="button"
                        data-action="create-report"
                        data-type="activity"
                        class="flex items-center justify-center space-x-2 px-4 py-3 rounded-lg bg-green-600 text-white hover:bg-green-700">
                    <i class="ri-line-chart-line"></i>
                    <span>Báo cáo hoạt động</span>
                </button>
                <button type="button"
                        data-action="create-report"
                        data-type="system"
                        class="flex items-center justify-center space-x-2 px-4 py-3 rounded-lg bg-purple-600 text-white hover:bg-purple-700">
                    <i class="ri-settings-3-line"></i>
                    <span>Báo cáo hệ thống</span>
                </button>
            </div>
        </form>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Tăng trưởng người dùng</h2>
                <a href="{{ route('admin.reports.export.userGrowth') }}"
                    class="text-sm text-blue-600 hover:text-blue-700 cursor-pointer whitespace-nowrap">
                    Xuất Excel
                </a>
            </div>
            <div class="space-y-4">
                @foreach($userGrowth as $index => $item)
                    @php
                        $count = (int) ($item['count'] ?? 0);

                        // Ẩn tháng không có user
                        if ($count === 0) continue;

                        // Tính % an toàn
                        $percent = ($maxValue ?? 1) > 0
                            ? (int) round($count / ($maxValue ?: 1) * 100)
                            : 0;
                        $percent = max(0, min(100, $percent));

                        // Lấy số tháng
                        try {
                            $monthNum = \Carbon\Carbon::createFromFormat('m/Y', $item['month'])->month;
                        } catch (\Throwable $e) {
                            $monthNum = 1; // fallback
                        }

                        // Màu theo quý
                        if ($monthNum >= 1 && $monthNum <= 3) {
                            $color = 'bg-blue-500';   // Q1
                        } elseif ($monthNum >= 4 && $monthNum <= 6) {
                            $color = 'bg-green-500';  // Q2
                        } elseif ($monthNum >= 7 && $monthNum <= 9) {
                            $color = 'bg-orange-500'; // Q3
                        } else {
                            $color = 'bg-purple-500'; // Q4
                        }
                    @endphp

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm text-gray-700">{{ $item['month'] }}</span>
                            <span class="text-sm font-semibold text-gray-900">
                                {{ number_format($count) }} người dùng
                            </span>
                        </div>

                        <div class="progress-container">
                            <div class="progress-bar {{ $color }}" style="--w: {{ $percent }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Phân bố hoạt động</h2>
                <a href="{{ route('admin.reports.export.activity') }}"
                class="text-sm text-blue-600 hover:text-blue-700 cursor-pointer whitespace-nowrap">
                    Xuất Excel
                </a>
            </div>
            <div class="space-y-4">
                <div class="space-y-4">
                    {{-- Đăng nhập --}}
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm text-gray-700">Đăng nhập</span>
                            <span class="text-sm font-semibold text-gray-900">
                                {{ $loginCount }} ({{ $percentLogin }}%)
                            </span>
                        </div>
                        <div class="progress-container">
                            <div class="progress-bar bg-blue-500" style="--w: {{ $percentLogin }}%;"></div>
                        </div>
                    </div>

                    {{-- Hoạt động --}}
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm text-gray-700">Hoạt động</span>
                            <span class="text-sm font-semibold text-gray-900">
                                {{ $activeCount }} ({{ $percentActive }}%)
                            </span>
                        </div>

                        <div class="progress-container">
                            <div class="progress-bar bg-green-500" style="--w: {{ $percentActive }}%;"></div>
                        </div>
                    </div>

                    {{-- Không hoạt động --}}
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm text-gray-700">Không hoạt động</span>
                            <span class="text-sm font-semibold text-gray-900">
                                {{ $inactiveCount }} ({{ $percentInactive }}%)
                            </span>
                        </div>

                        <div class="progress-container">
                            <div class="progress-bar bg-gray-400" style="--w: {{ $percentInactive }}%;"></div>
                        </div>
                    </div>

                    {{-- Bị khóa --}}
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm text-gray-700">Bị khóa</span>
                            <span class="text-sm font-semibold text-gray-900">
                                {{ $blockedCount }} ({{ $percentBlocked }}%)
                            </span>
                        </div>

                        <div class="progress-container">
                            <div class="progress-bar bg-red-500" style="--w: {{ $percentBlocked }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Báo cáo đã tạo</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tên báo cáo</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Mô tả</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Định dạng</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Ngày tạo</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Người tạo</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($reportLogs as $report)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="ri-file-excel-2-line text-xl text-green-600"></i>
                                    </div>
                                    <p class="text-sm font-medium text-gray-900">{{ $report->name }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $report->description }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 whitespace-nowrap">{{ strtoupper($report->format) }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $report->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $report->created_by }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    {{-- Download --}}
                                    <a href="{{ route('admin.reports.download', $report->id) }}"
                                        class="w-8 h-8 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer" title="Tải xuống">
                                        <i class="ri-download-line"></i>
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('admin.reports.destroy', $report->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa báo cáo này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Xóa">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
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
