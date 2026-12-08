<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Counter extends Model
{
    protected $table = 'qms_counters';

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

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(
            Service::class,
            'qms_counter_services',
            'counter_id',
            'service_id'
        )->withPivot('is_active')->withTimestamps();
    }

    public function calls(): HasMany
    {
        return $this->hasMany(QueueCall::class, 'counter_id');
    }
}