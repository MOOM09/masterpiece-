<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Event;

class EventController extends BaseCrudController
{
    protected string $model = Event::class;

    protected array $rules = [
        'name' => [
            0 => 'required',
            1 => 'array:en,ar,fr',
        ],
        'name.en' => 'required|string|max:255',
        'name.ar' => 'nullable|string|max:255',
        'name.fr' => 'nullable|string|max:255',
        'description' => 'nullable|array:en,ar,fr',
        'description.*' => 'nullable|string|max:20000',
        'images' => 'nullable|array|max:20',
        'images.*' => 'string|max:2048',
        'is_active' => 'sometimes|boolean',
        'slug' => [
            0 => 'required',
            1 => 'string',
            2 => 'max:100',
            3 => 'alpha_dash:ascii',
        ],
        'governorate_id' => 'required|integer|exists:governorates,id',
        'start_date' => 'required|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'start_time' => 'nullable|date_format:H:i',
        'end_time' => 'nullable|date_format:H:i',
        'location' => 'nullable|array:en,ar,fr',
        'location.*' => 'nullable|string|max:500',
        'google_maps_url' => 'nullable|url|max:500',
        'event_url' => 'nullable|url|max:500',
        'is_free' => 'sometimes|boolean',
        'ticket_price' => 'nullable|numeric|min:0|max:999999999.999',
        'is_trending' => 'sometimes|boolean',
        'category_ids' => 'sometimes|array',
        'category_ids.*' => 'integer|distinct|exists:event_categories,id',
    ];

    protected array $searchable = [
        0 => 'name->en',
        1 => 'name->ar',
        2 => 'name->fr',
        3 => 'slug',
    ];

    protected array $filterable = [
        0 => 'governorate_id',
        1 => 'is_active',
        2 => 'is_trending',
        3 => 'is_free',
    ];

    protected array $relations = [
        0 => 'governorate',
        1 => 'categories',
    ];

    protected array $uniqueFields = [
        0 => 'slug',
    ];

    protected array $categoryFields = [
        'category_ids' => 'categories',
    ];
}
