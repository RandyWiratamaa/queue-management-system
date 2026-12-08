<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $table = 'qms_services';

    protected $fillable = [
        'category_id',
        'code',
        'name',
        'queue_prefix',
        'khanza_kd_poli',
        'registration_mode',
        'queue_scope',
        'source_type',
        'requires_visit',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'requires_visit' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            ServiceCategory::class,
            'category_id'
        );
    }

    public function queues(): HasMany
    {
        return $this->hasMany(Queue::class, 'service_id');
    }

    public function counters(): BelongsToMany
    {
        return $this->belongsToMany(
            Counter::class,
            'qms_counter_services',
            'service_id',
            'counter_id'
        )->withPivot('is_active')->withTimestamps();
    }
}
