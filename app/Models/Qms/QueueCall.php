<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;

class QueueCall extends Model
{
    protected $table = 'qms_queue_calls';

    protected $fillable = [
        'queue_number',
        'service_id',
        'counter_id',
        'status',
        'called_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'called_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }
}
