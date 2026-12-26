<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\TourGuide;
use App\Models\TourismProgram;
use Illuminate\Http\Request;

class TourGuideController extends BaseCrudController
{
    protected string $model = TourGuide::class;

    protected array $rules = [
        'owner_id' => 'required|integer|exists:owners,id',
        'first_name' => 'required|string|max:100',
        'last_name' => 'required|string|max:100',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:16',
        'bio' => 'nullable|array:en,ar,fr',
        'bio.*' => 'nullable|string|max:20000',
        'qualification' => 'nullable|array:en,ar,fr',
        'qualification.*' => 'nullable|string|max:1000',
        'license_number' => 'nullable|string|max:255',
        'years_of_experience' => 'sometimes|integer|min:0|max:100',
        'languages' => 'required|array|min:1',
        'languages.*' => 'required|string|max:30',
        'price' => 'required|numeric|min:0|max:999999999.999',
        'price_unit' => 'required|in:hour,day',
        'images' => 'nullable|array|max:20',
        'images.*' => 'string|max:2048',
        'is_active' => 'sometimes|boolean',
        'place_ids' => 'sometimes|array',
        'place_ids.*' => 'integer|distinct|exists:places,id',
    ];

    protected array $searchable = [
        0 => 'first_name',
        1 => 'last_name',
        2 => 'email',
        3 => 'license_number',
    ];

    protected array $filterable = [
        0 => 'owner_id',
        1 => 'approval_status',
        2 => 'is_active',
    ];

    protected array $relations = [
        0 => 'owner',
        1 => 'places',
    ];

    protected array $uniqueFields = [
    ];

    protected array $categoryFields = [
        'place_ids' => 'places',
    ];

    public function update(Request $request, $id)
    {
        abort_if(TourGuide::findOrFail($id)->hourly_price !== null, 409, 'Use the guide verification dashboard.');

        return parent::update($request, $id);
    }

    public function destroy($id)
    {
        abort_if(TourGuide::findOrFail($id)->hourly_price !== null, 409, 'Use the guide verification dashboard.');

        return parent::destroy($id);
    }

    public function approval(Request $request, $id)
    {
        $data = $request->validate([
            'approval_status' => 'required|in:pending,approved,rejected',
        ]);

        $record = ($this->model)::findOrFail($id);

        abort_if($record->hourly_price !== null, 409, 'Use the guide verification dashboard to review the licence.');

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
