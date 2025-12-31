@php
    use Illuminate\Support\Str;

    $user = Auth::user();
    $shortName = $user
        ? Str::of($user->name)->trim()->explode(' ')->last()
        : '';
@endphp

@extends('layouts.mold-errors-admin')

@section('content')

<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Báo lỗi hệ thống</h1>
        <p class="text-sm text-gray-600 mt-1">Quản lý và xử lý các lỗi hệ thống được báo cáo</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- TỔNG SỐ LỖI --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Tổng số lỗi</p>
                    <p class="text-3xl font-bold text-gray-900">
                        {{ $totalErrors }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-gray-500 rounded-lg flex items-center justify-center">
                    <i class="ri-bug-line text-2xl text-white"></i>
                </div>
            </div>
        </div>

        {{-- LỖI NGHIÊM TRỌNG --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Lỗi nghiêm trọng</p>
                    <p class="text-3xl font-bold text-red-600">
                        {{ $criticalErrors }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center">
                    <i class="ri-error-warning-line text-2xl text-white"></i>
                </div>
            </div>
        </div>

        {{-- LỖI MỚI --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Lỗi mới</p>
                    <p class="text-3xl font-bold text-purple-600">
                        {{ $newErrors }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center">
                    <i class="ri-notification-badge-line text-2xl text-white"></i>
                </div>
            </div>
        </div>

        {{-- ĐANG XỬ LÝ --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Đang xử lý</p>
                    <p class="text-3xl font-bold text-blue-600">
                        {{ $inProgressErrors }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="ri-time-line text-2xl text-white"></i>
                </div>
            </div>
        </div>
    </div>


    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0 gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-sm font-medium text-gray-700">Mức độ:</span>
                <button id="levelAll" class="filter-btn level-btn px-3 py-1.5 rounded-lg text-sm transition-colors cursor-pointer whitespace-nowrap bg-gray-900 text-white" fdprocessedid="n656n">Tất cả</button>
                <button id="levelCritical" class="filter-btn level-btn px-3 py-1.5 rounded-lg text-sm transition-colors cursor-pointer whitespace-nowrap bg-red-100 text-red-700 hover:bg-red-200" fdprocessedid="rtzmkg">Nghiêm trọng</button>
                <button id="levelHigh" class="filter-btn level-btn px-3 py-1.5 rounded-lg text-sm transition-colors cursor-pointer whitespace-nowrap bg-orange-100 text-orange-700 hover:bg-orange-200" fdprocessedid="ychvh9">Cao</button>
                <button id="levelMedium" class="filter-btn level-btn px-3 py-1.5 rounded-lg text-sm transition-colors cursor-pointer whitespace-nowrap bg-yellow-100 text-yellow-700 hover:bg-yellow-200" fdprocessedid="zld97">Trung bình</button>
                <button id="levelLow" class="filter-btn level-btn px-3 py-1.5 rounded-lg text-sm transition-colors cursor-pointer whitespace-nowrap bg-blue-100 text-blue-700 hover:bg-blue-200" fdprocessedid="ocu4ls">Thấp</button>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-sm font-medium text-gray-700">Trạng thái:</span>
                <button id="statusAll" class="filter-btn status-btn px-3 py-1.5 rounded-lg text-sm transition-colors cursor-pointer whitespace-nowrap bg-gray-900 text-white" fdprocessedid="6pcmh5">Tất cả</button>
                <button id="statusNew" class="filter-btn status-btn px-3 py-1.5 rounded-lg text-sm transition-colors cursor-pointer whitespace-nowrap bg-purple-100 text-purple-700 hover:bg-purple-200" fdprocessedid="fnw4mo">Mới</button>
                <button id="statusInProgress" class="filter-btn status-btn px-3 py-1.5 rounded-lg text-sm transition-colors cursor-pointer whitespace-nowrap bg-blue-100 text-blue-700 hover:bg-blue-200" fdprocessedid="u0jomr">Đang xử lý</button>
                <button id="statusResolved" class="filter-btn status-btn px-3 py-1.5 rounded-lg text-sm transition-colors cursor-pointer whitespace-nowrap bg-green-100 text-green-700 hover:bg-green-200" fdprocessedid="rw7rh">Đã giải quyết</button>
            </div>
            <div class="relative flex-1 lg:max-w-xs">
                <i class="ri-search-line absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input id="searchBugInput" placeholder="Tìm kiếm lỗi..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 w-full text-sm" type="text" value fdprocessedid="zi9kj">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase trancking-wider">Lỗi</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase trancking-wider">Danh mục</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase trancking-wider">Mức độ</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase trancking-wider">Trạng thái</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase trancking-wider">Người báo cáo</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase trancking-wider">Ngày báo cáo</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 uppercase trancking-wider">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($errors as $error)
                    @php
                        $levelClass = match($error->level) {
                            'Cao' => 'bg-orange-100 text-orange-800',
                            'Trung bình' => 'bg-yellow-100 text-yellow-800',
                            'Thấp' => 'bg-blue-100 text-blue-800',
                            'Nghiêm trọng' => 'bg-red-100 text-red-800',
                            default => 'bg-gray-100 text-gray-800',
                        };

                        $statusClass = match($error->status) {
                            'Mới' => 'bg-purple-100 text-purple-800',
                            'Đang xử lý' => 'bg-blue-100 text-blue-800',
                            'Đã giải quyết' => 'bg-green-100 text-green-800',
                            default => 'bg-gray-100 text-gray-800',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50" data-id="{{ $error->id }}">
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $error->title }}</p>
                                <p class="text-xs text-gray-500 mt-1 line-clamp-1">{{ $error->description }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 whitespace-nowrap">
                                {{ $error->category }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap {{ $levelClass }}">
                                {{ $error->level }}
                            </span>
                        </td>
                        <td class="px-6 py-4 status-cell">
                            <span class="status-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap {{ $statusClass }}">
                                {{ $error->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $error->user->name ?? 'Unknown' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $error->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <button class="w-8 h-8 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer view-detail" data-id="{{ $error->id }}" title="Xem chi tiết">
                                    <i class="ri-eye-line"></i>
                                </button>

                                @if(!$error->resolved_at)
                                    <form action="{{ route('admin.errors.resolve', $error->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-8 h-8 flex items-center justify-center text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Đánh dấu đã giải quyết">
                                            <i class="ri-check-line"></i>
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.errors.destroy', $error->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Xóa">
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

<div id="modal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Chi tiết lỗi</h3>
            <button id="closeModal" class="w-8 h-8 flex items-center justify-center hover:bg-gray-100 rounded-lg transition-colors cursor-pointer" fdprocessedid="0v94uj">
                <i class="ri-close-line text-xl text-gray-600"></i>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề</label>
                <p class="text-sm text-gray-900" id="modalTitle"></p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả chi tiết</label>
                <p class="text-sm text-gray-900" id="modalDesc"></p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Danh mục</label>
                    <p class="text-sm text-gray-900" id="modalCategory"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mức độ</label>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap bg-orange-100 text-orange-800" id="modalLevel"></span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Người báo cáo</label>
                    <p class="text-sm text-gray-900" id="modalReporter"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ngày báo cáo</label>
                    <p class="text-sm text-gray-900" id="modalDate"></p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap bg-blue-100 text-blue-800" id="modalStatus"></span>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Người xử lý</label>
                    <p class="text-sm text-gray-900" id="modalHandler"></p>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cập nhật trạng thái</label>
                <select id="modalStatusSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm cursor-pointer" fdprocessedid="a4gxv2">
                    <option value="new">Mới</option>
                    <option value="in-progress">Đang xử lý</option>
                </select>
            </div>
        </div>
        <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
            <button id="closeModalBtn" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors cursor-pointer whitespace-nowrap" fdprocessedid="3pabt5">Đóng</button>
        </div>
    </div>
</div>

@endsection
