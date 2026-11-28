<?php

namespace App\Models;

use App\Models\Concerns\HasPublishingScopes;
use Illuminate\Database\Eloquent\Model;

class Sector extends Model
{
    use HasPublishingScopes;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'highlights',
        'icon',
        'image',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
