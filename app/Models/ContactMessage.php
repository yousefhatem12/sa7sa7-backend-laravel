<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'company_name',
        'sector_name',
        'request_type',
        'message',
        'status',
        'admin_notes',
    ];
}
