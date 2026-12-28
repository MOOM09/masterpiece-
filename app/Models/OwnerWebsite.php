<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OwnerWebsite extends Model
{
    protected $fillable = [
        'owner_id',
        'establishment_key',
        'name',
        'slug',
        'tagline',
        'intro',
        'theme',
        'template',
        'logo_path',
        'hero_image_path',
        'maps_url',
    ];

    protected function casts(): array
    {
        return [
            'design' => 'array',
            'is_published' => 'boolean',
            'is_active' => 'boolean',
            'trial_started_at' => 'datetime',
            'trial_ends_at' => 'datetime',
            'paid_until' => 'datetime',
            'ai_generated_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(
            OwnerWebsiteSection::class,
            'website_id'
        )->orderBy('sort_order')->orderBy('id');
    }

    public function hasValidSubscription(): bool
    {
        return ($this->trial_ends_at?->isFuture() ?? false)
            || ($this->paid_until?->isFuture() ?? false);
    }

    public function hasAccess(): bool
    {
        return $this->is_active
            && $this->is_published
            && $this->hasValidSubscription();
    }
}
