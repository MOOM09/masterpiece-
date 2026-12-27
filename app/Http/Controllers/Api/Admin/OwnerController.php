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

        return \Illuminate\Support\Facades\DB::transaction(function () use ($id, $data, $request) {
            $owner = Owner::whereKey($id)->lockForUpdate()->firstOrFail();
            $initial = $owner->establishmentApplications()->where('initial', true);
            abort_if((clone $initial)->where('status', 'pending')->exists() || ((clone $initial)->exists() && ! (clone $initial)->where('status', 'approved')->exists()), 409, 'Review the establishment application in the admin portal.');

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
        });
    }
}
