<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Place;

class PlaceController extends BaseCrudController
{
    protected string $model = Place::class;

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
        'address' => 'nullable|array:en,ar,fr',
        'address.*' => 'nullable|string|max:500',
        'google_maps_url' => 'nullable|url|max:500',
        'latitude' => 'nullable|numeric|between:-90,90',
        'longitude' => 'nullable|numeric|between:-180,180',
        'entrance_fee' => 'nullable|numeric|min:0|max:999999999.999',
        'category_ids' => 'sometimes|array',
        'category_ids.*' => 'integer|distinct|exists:place_categories,id',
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
