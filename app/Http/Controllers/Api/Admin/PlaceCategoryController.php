<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\PlaceCategory;

class PlaceCategoryController extends BaseCrudController
{
    protected string $model = PlaceCategory::class;

    protected array $rules = [
        'name' => [
            0 => 'required',
            1 => 'array:en,ar,fr',
        ],
        'name.en' => 'required|string|max:255',
        'name.ar' => 'nullable|string|max:255',
        'name.fr' => 'nullable|string|max:255',
        'is_active' => 'sometimes|boolean',
        'slug' => [
            0 => 'required',
            1 => 'string',
            2 => 'max:100',
            3 => 'alpha_dash:ascii',
        ],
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
