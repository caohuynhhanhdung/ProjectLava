<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class ReportLog extends Model
{
    protected $table = 'report_logs';
    protected $fillable = [
        'name', 'description', 'format', 'path', 'created_by'
    ];
}

