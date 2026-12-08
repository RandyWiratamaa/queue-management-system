<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;

class CounterService extends Model
{
    protected $table = 'qms_counter_services';

    protected $fillable = [
        'counter_id',
        'service_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
