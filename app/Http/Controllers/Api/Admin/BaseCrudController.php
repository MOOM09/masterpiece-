<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminImageUploads;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

abstract class BaseCrudController extends Controller
{
    protected string $model;

    protected array $searchable = [];

    protected array $filterable = [];

    protected array $relations = [];

    protected array $rules = [];

    protected array $uniqueFields = [];

    protected array $categoryFields = [];

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:200',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = ($this->model)::query()
            ->with($this->relations);

        if ($request->filled('search') && $this->searchable) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                foreach ($this->searchable as $field) {
                    $q->orWhere($field, 'like', "%{$search}%");
                }
            });
        }

        foreach ($this->filterable as $field) {
            if ($request->filled($field)) {
                $request->validate([
                    $field => 'string|max:100',
                ]);

                $query->where($field, $request->input($field));
            }
        }

        return response()->json(
            $query->latest('id')->paginate(
                $request->integer('per_page', 10)
            )
        );
    }

    public function show($id)
    {
        return response()->json([
            'data' => ($this->model)::with($this->relations)
                ->findOrFail($id),
        ]);
    }

    protected function validatedData(Request $request, $record = null)
    {
        $rules = $this->rules;

        foreach ($this->uniqueFields as $field) {
            $table = (new $this->model)->getTable();

            $unique = Rule::unique($table, $field);

            if ($record) {
                $unique->ignore($record->getKey());
            }

            $rules[$field][] = $unique;
        }

        if ($record && $request->isMethod('PATCH')) {
            foreach ($rules as $field => $rule) {
                $rules[$field] = array_merge(
                    ['sometimes'],
                    is_array($rule) ? $rule : explode('|', $rule)
                );
            }
        }

        return $request->validate($rules);
    }

    public function store(Request $request)
    {
        $uploads = new AdminImageUploads($request, array_key_exists('images', $this->rules));
        $data = $this->validatedData($request);

        $record = $uploads->persist($data, function (array $data) {
            return DB::transaction(
                function () use ($data) {
                    $record = ($this->model)::create(
                        array_diff_key($data, $this->categoryFields)
                    );

                    $this->syncRelations($record, $data);

                    return $record;
                }
            );
        });

        return response()->json([
            'message' => 'Record created successfully.',
            'data' => $record->load($this->relations),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $record = ($this->model)::findOrFail($id);

        $uploads = new AdminImageUploads($request, array_key_exists('images', $this->rules));
        $data = $this->validatedData($request, $record);

        $uploads->persist($data, function (array $data) use ($record) {
            return DB::transaction(
                function () use ($record, $data) {
                    $record->update(
                        array_diff_key($data, $this->categoryFields)
                    );

                    $this->syncRelations($record, $data);
                }
            );
        });

        return response()->json([
            'message' => 'Record updated successfully.',
            'data' => $record->refresh()->load($this->relations),
        ]);
    }

    protected function syncRelations($record, array $data): void
    {
        foreach ($this->categoryFields as $field => $relation) {
            if (array_key_exists($field, $data)) {
                $record->{$relation}()->sync($data[$field]);
            }
        }
    }

    public function destroy($id)
    {
        $record = ($this->model)::findOrFail($id);

        try {
            $record->delete();
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23000') {
                return response()->json([
                    'message' => 'Cannot delete a record with related data.',
                ], 409);
            }

            throw $exception;
        }

        return response()->json([
            'message' => 'Record deleted successfully.',
        ]);
    }
}
