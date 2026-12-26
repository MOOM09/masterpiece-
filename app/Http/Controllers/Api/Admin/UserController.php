<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends ReadOnlyController
{
    protected string $model = User::class;

    protected array $searchable = [
        'first_name', 'last_name', 'email', 'phone',
    ];

    protected array $filterable = [
        'role', 'country', 'is_active',
    ];

    public function status(Request $request, $id)
    {
        $data = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $user = User::findOrFail($id);

        if ($user->isAdmin()) {
            return response()->json([
                'message' => 'Admin accounts cannot be disabled here.',
            ], 403);
        }

        $user->is_active = $data['is_active'];
        $user->save();

        if (! $user->is_active) {
            $user->tokens()->delete();
        }

        return response()->json([
            'message' => 'User status updated.',
            'data' => $user,
        ]);
    }
}
