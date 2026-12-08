<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;

class QueueEvent extends Model
{
    protected $table = 'qms_queue_events';

    protected $fillable = [
        'queue_number',
        'service_id',
        'counter_id',
        'event_type',
        'event_time',
    ];

    protected function casts(): array
    {
        return [
            'event_time' => 'datetime',
        ];
    }
}
