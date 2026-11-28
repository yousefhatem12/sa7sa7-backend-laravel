<?php

namespace App\Models;

use App\Models\Concerns\HasPublishingScopes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    use HasPublishingScopes;

    protected $fillable = [
        'code',
        'name',
        'slug',
        'short_description',
        'description',
        'icon',
        'image',
        'connected_modules',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'connected_modules' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function features(): HasMany
    {
        return $this->hasMany(Feature::class)->ordered();
    }

    public function tutorials(): HasMany
    {
        return $this->hasMany(Tutorial::class)->ordered();
    }
}
