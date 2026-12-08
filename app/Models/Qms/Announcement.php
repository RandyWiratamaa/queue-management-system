<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $table = 'qms_announcements';

    protected $fillable = [
        'title',
        'content',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
