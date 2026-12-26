<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\ProgramActivity;
use App\Models\TourismProgram;
use Illuminate\Http\Request;

class ProgramActivityController extends BaseCrudController
{
    protected string $model = ProgramActivity::class;

    protected array $rules = [
        'tourism_program_id' => 'required|integer|exists:tourism_programs,id',
        'place_id' => 'nullable|integer|exists:places,id',
        'day_number' => 'required|integer|min:1|max:365',
        'activity_order' => 'required|integer|min:1',
        'name' => [
            0 => 'required',
            1 => 'array:en,ar,fr',
        ],
        'name.en' => 'required|string|max:255',
        'name.ar' => 'nullable|string|max:255',
        'name.fr' => 'nullable|string|max:255',
        'description' => 'nullable|array:en,ar,fr',
        'description.*' => 'nullable|string|max:20000',
    ];

    protected array $searchable = [
        0 => 'name->en',
        1 => 'name->ar',
        2 => 'name->fr',
    ];

    protected array $filterable = [
        0 => 'tourism_program_id',
        1 => 'place_id',
    ];

    protected array $relations = [
        0 => 'tourismProgram',
        1 => 'place',
    ];

    protected array $uniqueFields = [
    ];

    protected array $categoryFields = [
    ];

    protected function validatedData(Request $request, $record = null)
    {
        $data = parent::validatedData($request, $record);
        $ids = array_filter([$record?->tourism_program_id, $data['tourism_program_id'] ?? null]);
        abort_if(TourismProgram::whereIn('id', $ids)->whereNotNull('destinations')->exists(), 409, 'Use the program itinerary manager.');

        return $data;
    }

    public function destroy($id)
    {
        $activity = ProgramActivity::findOrFail($id);
        abort_if($activity->tourismProgram?->destinations !== null, 409, 'Use the program itinerary manager.');

        return parent::destroy($id);
    }
}
