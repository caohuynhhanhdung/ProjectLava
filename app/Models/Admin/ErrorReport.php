<?php

namespace App\Models\Admin;
use App\Models\Admin\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ErrorReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'category',
        'description',
        'level',
        'status',
        'resolved_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
