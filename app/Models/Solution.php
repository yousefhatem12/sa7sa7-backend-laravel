<?php

namespace App\Models;

use App\Models\Concerns\HasPublishingScopes;
use Illuminate\Database\Eloquent\Model;

class Solution extends Model
{
    use HasPublishingScopes;

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'description',
        'workflow_steps',
        'icon',
        'image',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'workflow_steps' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
