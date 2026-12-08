<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'qms_settings';

    protected $fillable = [
        'key',
        'value',
    ];
}
