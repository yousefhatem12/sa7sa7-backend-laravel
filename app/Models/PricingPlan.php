<?php

namespace App\Models;

use App\Models\Concerns\HasPublishingScopes;
use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    use HasPublishingScopes;

    protected $fillable = [
        'name',
        'slug',
        'badge',
        'description',
        'monthly_price',
        'yearly_price',
        'currency',
        'features_list',
        'cta_text',
        'cta_url',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'monthly_price' => 'decimal:2',
            'yearly_price' => 'decimal:2',
            'features_list' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
