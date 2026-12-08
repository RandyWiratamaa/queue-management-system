<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    protected $table = 'qms_user_roles';

    protected $fillable = [
        'user_id',
        'role_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
