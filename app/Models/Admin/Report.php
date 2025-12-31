<?php

namespace App\Models\Admin;
use App\Models\Admin\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = 'reports';

    protected $fillable = [
        'user_id',
        'type',
        'file_path',
    ];

    protected $casts = [
        'type' => 'string',
    ];

    // ============ QUAN HỆ ============

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ============ FILTER DỮ LIỆU THEO THỜI GIAN ============

    public function scopeBetweenDates($query, $start, $end)
    {
        if ($start && $end) {
            return $query->whereBetween('created_at', [$start, $end]);
        }
        return $query;
    }
}
