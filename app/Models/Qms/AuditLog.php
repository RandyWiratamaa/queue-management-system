<?php

namespace App\Models\Qms;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'qms_audit_logs';

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'ip_address',
    ];
}
