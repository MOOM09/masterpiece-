<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Tradition;

class TraditionController extends BaseCrudController
{
    protected string $model = Tradition::class;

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
        'occasion' => 'nullable|array:en,ar,fr',
        'occasion.*' => 'nullable|string|max:500',
    ];

    protected array $searchable = [
        0 => 'name->en',
        1 => 'name->ar',
        2 => 'name->fr',
    ];

    protected array $filterable = [
        0 => 'is_active',
    ];

    protected array $relations = [
    ];

    protected array $uniqueFields = [
    ];

    protected array $categoryFields = [
    ];
}
