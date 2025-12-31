<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\ErrorReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;
use App\Models\Admin\ActivityLog;
use App\Models\Admin\Notification;

class ErrorReportController extends Controller
{
    // ===================== DANH SÁCH =====================
    public function index()
    {
        $errors = ErrorReport::with('user')
            ->orderByDesc('created_at')
            ->get();

        // ====== THỐNG KÊ ======
        $totalErrors      = ErrorReport::count();
        $criticalErrors   = ErrorReport::where('level', 'Nghiêm trọng')->count();
        $newErrors        = ErrorReport::where('status', 'Mới')->count();
        $inProgressErrors = ErrorReport::where('status', 'Đang xử lý')->count();

        return view('admin.errors', compact(
            'errors',
            'totalErrors',
            'criticalErrors',
            'newErrors',
            'inProgressErrors'
        ));
    }

    // ===================== TẠO BÁO LỖI =====================
    public function store(Request $req)
    {
        $req->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'level'       => 'nullable|in:Thấp,Trung bình,Cao,Nghiêm trọng',
        ]);

        ErrorReport::create([
            'user_id'     => Auth::id(),
            'title'       => $req->title,
            'description' => $req->description,
            'level'       => $req->level ?? 'Cao',
            'status'      => 'Mới',           // ✅ LƯU DB
            'resolved_at' => null,
        ]);

        NotificationService::create([
            'type' => 'error',
            'title' => 'Lỗi hệ thống',
            'message' => $req->title,
            'icon' => 'ri-error-warning-line',
            'color' => 'red',
        ]);

        ActivityLog::create([
            'user_name' => 'Hệ thống',
            'action'    => 'Báo cáo lỗi hệ thống',
            'icon'      => 'ri-error-warning-line',
            'color'     => 'orange',
        ]);

        return back()->with('success', 'Đã gửi báo lỗi');
    }

    // ===================== CẬP NHẬT TRẠNG THÁI (AJAX) =====================
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:new,in-progress',
        ]);

        $map = [
            'new'         => 'Mới',
            'in-progress' => 'Đang xử lý',
        ];

        $error = ErrorReport::findOrFail($id);

        $newStatus = $map[$request->status];

        $error->status = $newStatus;

        // Nếu đã giải quyết → set thời gian
        if ($newStatus === 'Đã giải quyết') {
            $error->resolved_at = now();
        } else {
            $error->resolved_at = null;
        }

        $error->save(); // ✅ LƯU DB THẬT

        return response()->json([
            'success' => true,
            'status'  => $error->status,
        ]);
    }

    // ===================== ĐÁNH DẤU ĐÃ GIẢI QUYẾT =====================
    public function resolve($id)
    {
        $error = ErrorReport::findOrFail($id);

        $error->update([
            'status'      => 'Đã giải quyết',
            'resolved_at' => now(),
        ]);

        // GỬI THÔNG BÁO CHO USER
        Notification::create([
            'user_id' => $error->user_id, // Gửi đúng người đã báo lỗi
            'title'   => 'Lỗi đã được khắc phục!',
            'message' => 'Báo cáo "' . $error->title . '" của bạn đã được xử lý!',
            'icon'    => 'bi bi-check-circle-fill',
            'color'   => 'success',
            'is_read' => false,
        ]);

        return back()->with('success', 'Đã giải quyết báo lỗi và thông báo cho người dùng');
    }

    // ===================== XÓA =====================
    public function destroy($id)
    {
        ErrorReport::findOrFail($id)->delete();

        return back()->with('success', 'Đã xóa báo lỗi');
    }
}
