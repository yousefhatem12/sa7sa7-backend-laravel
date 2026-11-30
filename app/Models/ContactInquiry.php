<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'message',
        'email',
        'business_name',
        'inquiry_type',
        'subject',
        'formatted_whatsapp_message',
        'whatsapp_url',
        'status',
    ];
}
