<?php

// app/Http/Controllers/Admin/PriorityLevelController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\PriorityLevel;
use Illuminate\Http\Request;

class PriorityLevelController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'color' => 'required|string',
            'level' => 'required|integer|min:1|max:10',
        ]);

        PriorityLevel::create($request->only('name','color','level'));

        return back()->with('success', 'Đã thêm mức độ');
    }

    public function update(Request $request, PriorityLevel $level)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'color' => 'required|string',
            'level' => 'required|integer|min:1|max:10',
        ]);

        $level->update($request->only('name','color','level'));

        return back()->with('success', 'Đã cập nhật mức độ');
    }

    public function destroy(PriorityLevel $level)
    {
        $level->delete();
        return back()->with('success', 'Đã xóa mức độ');
    }
}

