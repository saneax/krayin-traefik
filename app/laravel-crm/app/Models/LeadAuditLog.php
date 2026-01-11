<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadAuditLog extends Model
{
    protected $table = 'lead_audit_logs';

    protected $fillable = [
        'lead_id',
        'user_id',
        'action',
        'message',
        'from_stage_id',
        'to_stage_id',
        'payload',
        'ip_address',
    ];

    protected $casts = [
        'payload' => 'array',
    ];
}
