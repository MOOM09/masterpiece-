<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\TourismProgram;
use Illuminate\Http\Request;

class TourismProgramController extends BaseCrudController
{
    protected string $model = TourismProgram::class;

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
        'company_id' => 'required|integer|exists:companies,id',
        'duration_days' => 'required|integer|min:1|max:365',
        'price_per_person' => 'required|numeric|min:0|max:999999999.999',
        'capacity' => 'nullable|integer|min:1',
    ];

    protected array $searchable = [
        0 => 'name->en',
        1 => 'name->ar',
        2 => 'name->fr',
    ];

    protected array $filterable = [
        0 => 'company_id',
        1 => 'approval_status',
        2 => 'is_active',
    ];

    protected array $relations = [
        0 => 'company',
        1 => 'activities',
    ];

    protected array $uniqueFields = [
    ];

    protected array $categoryFields = [
    ];

    public function update(Request $request, $id)
    {
        $p = TourismProgram::findOrFail($id);
        if ($p->destinations !== null) {
            return response()->json(['message' => 'Use Manage program itineraries and fixed departures.'], 409);
        }

        return parent::update($request, $id);
    }

    public function destroy($id)
    {
        $p = TourismProgram::findOrFail($id);
        if ($p->departures()->exists()) {
            return response()->json(['message' => 'Close departures instead of deleting a scheduled program.'], 409);
        }

        return parent::destroy($id);
    }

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
