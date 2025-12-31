<?php

namespace App\Http\Controllers;

use App\Models\Admin\ErrorReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserErrorReportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required',
            'description' => 'nullable|string',
            'level'       => 'required|in:Thấp,Trung bình,Cao,Nghiêm trọng',
        ]);

        ErrorReport::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'category'    => $request->category,
            'description' => $request->description,
            'level'       => $request->level,
            'status'      => 'Mới',
        ]);

        return back()->with('success', 'Cảm ơn bạn! Báo cáo lỗi đã được gửi đi.');
    }
}
