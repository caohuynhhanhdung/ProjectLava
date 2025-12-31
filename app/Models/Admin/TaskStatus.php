<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TaskStatus extends Model
{
    protected $fillable = [
        'name',
        'color',
        'description',
    ];
}
