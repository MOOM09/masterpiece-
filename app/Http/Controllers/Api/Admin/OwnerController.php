<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends ReadOnlyController
{
    protected string $model = Owner::class;

    protected array $searchable = ['business_name'];

    protected array $filterable = ['approval_status'];

    protected array $relations = ['user'];

    public function approval(Request $request, $id)
    {
        $data = $request->validate([
            'approval_status' => 'required|in:approved,rejected,pending',
            'rejection_reason' => 'nullable|required_if:approval_status,rejected|string|max:2000',
        ]);

        $owner = Owner::findOrFail($id);

        $owner->approval_status = $data['approval_status'];
        $owner->reviewed_by = $request->user()->id;
        $owner->reviewed_at = now();

        $owner->rejection_reason =
            $data['approval_status'] === 'rejected'
                ? $data['rejection_reason']
                : null;

        $owner->save();

        return response()->json([
            'message' => 'Owner approval updated.',
            'data' => $owner->load('user'),
        ]);
    }
}
