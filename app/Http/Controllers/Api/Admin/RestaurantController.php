<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Restaurant;
use App\Models\TourismProgram;
use Illuminate\Http\Request;

class RestaurantController extends BaseCrudController
{
    protected string $model = Restaurant::class;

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
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|regex:/^\\+[1-9][0-9]{1,14}$/',
        'website_url' => 'nullable|url|max:500',
        'owner_id' => 'nullable|integer|exists:owners,id',
        'governorate_id' => 'required|integer|exists:governorates,id',
        'address' => 'nullable|array:en,ar,fr',
        'address.*' => 'nullable|string|max:500',
        'google_maps_url' => 'nullable|url|max:500',
        'latitude' => 'nullable|numeric|between:-90,90',
        'longitude' => 'nullable|numeric|between:-180,180',
        'external_id' => 'nullable|required_with:external_provider|string|max:191',
        'external_provider' => 'nullable|required_with:external_id|string|max:100',
        'cuisine_type' => 'nullable|array:en,ar,fr',
        'cuisine_type.*' => 'nullable|string|max:255',
        'average_meal_price' => 'nullable|numeric|min:0|max:999999999.999',
    ];

    protected array $searchable = [
        0 => 'name->en',
        1 => 'name->ar',
        2 => 'name->fr',
    ];

    protected array $filterable = [
        0 => 'governorate_id',
        1 => 'owner_id',
        2 => 'approval_status',
        3 => 'is_active',
    ];

    protected array $relations = [
        0 => 'governorate',
        1 => 'owner',
    ];

    protected array $uniqueFields = [
    ];

    protected array $categoryFields = [
    ];

    public function approval(Request $request, $id)
    {
        $data = $request->validate([
            'approval_status' => 'required|in:pending,approved,rejected',
        ]);

        $record = ($this->model)::findOrFail($id);

        if ($data['approval_status'] === 'approved') {
            $owner = $record instanceof TourismProgram
                ? $record->company?->owner
                : $record->owner;

            if ($owner && $owner->approval_status !== 'approved') {
                return response()->json([
                    'message' => 'The owner must be approved first.',
                ], 422);
            }

            if ($record instanceof TourismProgram
                && $record->company?->approval_status !== 'approved') {
                return response()->json([
                    'message' => 'The company must be approved first.',
                ], 422);
            }
        }

        $record->approval_status = $data['approval_status'];
        $record->save();

        return response()->json([
            'message' => 'Approval status updated.',
            'data' => $record,
        ]);
    }
}
