<?php

// app/Http/Controllers/Admin/TaskStatusController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\TaskStatus;
use Illuminate\Http\Request;

class TaskStatusController extends Controller
{
    // Lưu trạng thái mới
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'color'       => 'required|string',
            'description' => 'nullable|string',
        ]);

        TaskStatus::create($request->only('name','color','description'));

        return back()->with('success', 'Đã thêm trạng thái');
    }

    // Cập nhật trạng thái
    public function update(Request $request, TaskStatus $status)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'color'       => 'required|string',
            'description' => 'nullable|string',
        ]);

        $status->update($request->only('name','color','description'));

        return back()->with('success', 'Đã cập nhật trạng thái');
    }

    // Xóa
    public function destroy(TaskStatus $status)
    {
        $status->delete();
        return back()->with('success', 'Đã xóa trạng thái');
    }
}

