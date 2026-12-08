<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Queue extends Model
{
    protected $table = 'qms_queues';

    protected $fillable = [
        'public_id',
        'service_id',
        'parent_queue_id',
        'device_id',
        'queue_date',
        'sequence_number',
        'queue_number',
        'khanza_no_rawat',
        'khanza_no_rkm_medis',
        'patient_display_name',
        'source_type',
        'source_reference',
        'status',
        'priority',
        'idempotency_key',
        'called_at',
        'started_at',
        'completed_at',
        'cancelled_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'queue_date' => 'date',
            'called_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            Queue::class,
            'parent_queue_id'
        );
    }

    public function children(): HasMany
    {
        return $this->hasMany(
            Queue::class,
            'parent_queue_id'
        );
    }

    public function calls(): HasMany
    {
        return $this->hasMany(QueueCall::class, 'queue_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(QueueEvent::class, 'queue_id');
    }
}
