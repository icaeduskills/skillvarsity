<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lead extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'first_name',
        'last_name',
        'email',
        'mobile',
        'university',
        'city',
        'utm_campaign',
        'utm_source',
        'lead_type',
        'utm_term',
        'utm_device',
        'utm_adgroup',
        'utm_content',
        'utm_creative',
        'utm_adset',
        'source_url',
        'store_area',
        'crm',
        'crm_status',
        'crm_response',
        'agnyx_status',
        'agnyx_response',
        'whatsapp_status',
        'message_status',
        'mail_status',
        'created_at',
    ];
}
