<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Idea extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'image',
        'status',
        'linked_type',
        'linked_id',
        'converted_type',
        'converted_id',
    ];

    public function markConverted(string $type, int $id)
    {
        if ($this->status === 'converted') {
            throw new \LogicException('Idea already converted');
        }

        if (!in_array($type, ['task', 'project'])) {
            throw new \InvalidArgumentException('Invalid convert type');
        }

        $this->update([
            'status' => 'converted',
            'converted_type' => $type,
            'converted_id' => $id,
        ]);
    }

    public function isConverted(): bool
    {
        return $this->status === 'converted';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
