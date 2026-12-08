<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $table = 'qms_devices';

    protected $fillable = [
        'code',
        'name',
        'location',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
