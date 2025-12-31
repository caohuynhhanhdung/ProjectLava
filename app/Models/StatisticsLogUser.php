<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatisticsLogUser extends Model
{
    use HasFactory;

    protected $table = 'statistics_logs_user';

    protected $fillable = [
        'user_id',
        'total_projects',
        'completed_projects',
        'total_tasks',
        'completed_tasks',
        'log_date',
    ];

    /* Ép kiểu dữ liệu */
    protected $casts = [
        'log_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /* % hoàn thành công việc */
    public function getTaskProgressAttribute(): int
    {
        if ($this->total_tasks === 0) {
            return 0;
        }

        return (int) round(
            ($this->completed_tasks / $this->total_tasks) * 100
        );
    }

    /* % hoàn thành dự án */
    public function getProjectProgressAttribute(): int
    {
        if ($this->total_projects === 0) {
            return 0;
        }

        return (int) round(
            ($this->completed_projects / $this->total_projects) * 100
        );
    }
}
