<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;

class IntegrationLog extends Model
{
    protected $table = 'qms_integration_logs';

    protected $fillable = [
        'request',
        'response',
        'status_code',
        'endpoint',
        'method',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }
}
