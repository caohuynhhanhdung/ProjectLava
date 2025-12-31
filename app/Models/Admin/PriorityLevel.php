<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class PriorityLevel extends Model
{
    protected $fillable = [
        'name',
        'color',
        'level',
    ];
}
