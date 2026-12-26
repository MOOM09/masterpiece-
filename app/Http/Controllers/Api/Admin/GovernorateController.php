<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Governorate;

class GovernorateController extends BaseCrudController
{
    protected string $model = Governorate::class;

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
        'carousel_image' => 'nullable|string|max:2048',
        'carousel_region' => 'nullable|array:en,ar,fr',
        'carousel_region.*' => 'nullable|string|max:2000',
        'carousel_summary' => 'nullable|array:en,ar,fr',
        'carousel_summary.*' => 'nullable|string|max:2000',
        'carousel_landmark' => 'nullable|array:en,ar,fr',
        'carousel_landmark.*' => 'nullable|string|max:2000',
        'carousel_landmark_description' => 'nullable|array:en,ar,fr',
        'carousel_landmark_description.*' => 'nullable|string|max:2000',
        'is_active' => 'sometimes|boolean',
        'slug' => [
            0 => 'required',
            1 => 'string',
            2 => 'max:100',
            3 => 'alpha_dash:ascii',
        ],
        'latitude' => 'nullable|numeric|between:-90,90',
        'longitude' => 'nullable|numeric|between:-180,180',
    ];

    protected array $searchable = [
        0 => 'name->en',
        1 => 'name->ar',
        2 => 'name->fr',
        3 => 'slug',
    ];

    protected array $filterable = [
        0 => 'is_active',
    ];

    protected array $relations = [
    ];

    protected array $uniqueFields = [
        0 => 'slug',
    ];

    protected array $categoryFields = [
    ];
}
