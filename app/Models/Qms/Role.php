<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'qms_roles';

    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
