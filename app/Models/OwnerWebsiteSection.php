<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OwnerWebsiteSection extends Model
{
    protected $fillable = [
        'resource_type',
        'resource_id',
        'title',
        'description',
        'images',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'resource_id' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function website(): BelongsTo
    {
        return $this->belongsTo(
            OwnerWebsite::class,
            'website_id'
        );
    }
}
