<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\ProgramActivity;
use Illuminate\Http\Request;

class ProgramActivityController extends BaseCrudController
{
    protected string $model = ProgramActivity::class;

    protected array $rules = array (
  'tourism_program_id' => 'required|integer|exists:tourism_programs,id',
  'place_id' => 'nullable|integer|exists:places,id',
  'day_number' => 'required|integer|min:1|max:365',
  'activity_order' => 'required|integer|min:1',
  'name' => 
  array (
    0 => 'required',
    1 => 'array:en,ar,fr',
  ),
  'name.en' => 'required|string|max:255',
  'name.ar' => 'nullable|string|max:255',
  'name.fr' => 'nullable|string|max:255',
  'description' => 'nullable|array:en,ar,fr',
  'description.*' => 'nullable|string|max:20000',
);

    protected array $searchable = array (
  0 => 'name->en',
  1 => 'name->ar',
  2 => 'name->fr',
);

    protected array $filterable = array (
  0 => 'tourism_program_id',
  1 => 'place_id',
);

    protected array $relations = array (
  0 => 'tourismProgram',
  1 => 'place',
);

    protected array $uniqueFields = array (
);

    protected array $categoryFields = array (
);


}