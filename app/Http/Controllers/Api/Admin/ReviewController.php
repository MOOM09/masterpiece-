<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends ReadOnlyController
{
    protected string $model = Review::class;

    protected array $searchable = ['comment'];

    protected array $filterable = ['rating', 'is_active'];

    protected array $relations = ['booking.user'];

    public function status(Request $request, $id)
    {
        $data = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $review = Review::findOrFail($id);

        $review->is_active = $data['is_active'];
        $review->save();

        return response()->json([
            'message' => 'Review visibility updated.',
            'data' => $review,
        ]);
    }
}
