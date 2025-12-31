<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BackupLog extends Model
{
    use HasFactory;

    protected $table = 'backup_logs';

    protected $fillable = [
        'file_name',
        'file_size',
        'backup_time',
        'type',
        'status',
        'folder_name',
    ];

    public $timestamps = false;
}

