<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends ReadOnlyController
{
    protected string $model = Booking::class;

    protected array $searchable = [
        'external_booking_reference', 'booking_type',
    ];

    protected array $filterable = [
        'status', 'booking_type', 'booking_source', 'user_id',
    ];

    protected array $relations = [
        'user', 'hotel', 'restaurant',
        'tourGuide', 'tourismProgram',
    ];

    public function status(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:completed,cancelled,failed',
        ]);

        return DB::transaction(function () use ($id, $data) {
            $booking = Booking::lockForUpdate()->findOrFail($id);

            if ($booking->booking_type === 'hotel' && ($booking->booking_details['test_mode'] ?? false) === true) {
                return response()->json(['message' => 'Use the hotel booking payment and cancellation workflow.'], 409);
            }

            if ($booking->booking_type === 'tourism_program' && $booking->program_departure_id && ($data['status'] !== 'completed' || ! empty($booking->booking_details['refund_state']))) {
                return response()->json(['message' => 'Use the program payment and refund workflow.'], 409);
            }

            if ($booking->booking_type === 'tour_guide' && $booking->guide_request_status !== null && ($data['status'] !== 'completed' || ! empty($booking->booking_details['refund_state']))) {
                return response()->json(['message' => 'Use the guide request and refund workflow.'], 409);
            }

            if ($booking->local_flight_id && ($data['status'] !== 'completed' || ! empty($booking->booking_details['refund_state']))) {
                return response()->json(['message' => 'Use the local flight payment workflow.'], 409);
            }

            if ($booking->booking_source === 'external') {
                return response()->json([
                    'message' => 'External bookings require provider integration.',
                ], 409);
            }

            $allowed = match ($booking->status) {
                'pending' => ['cancelled', 'failed'],
                'confirmed' => ['completed', 'cancelled'],
                default => []
            };

            if (! in_array($data['status'], $allowed)) {
                return response()->json([
                    'message' => 'Invalid booking status transition.',
                ], 422);
            }

            if ($data['status'] === 'cancelled'
                && $booking->payments()
                    ->whereIn('status', ['paid', 'partially_refunded'])
                    ->exists()) {
                return response()->json([
                    'message' => 'Refund processing is required first.',
                ], 409);
            }

            if ($data['status'] === 'completed'
                && (! $booking->ends_at || $booking->ends_at->isFuture())) {
                return response()->json([
                    'message' => 'The booking has not ended.',
                ], 422);
            }

            $booking->status = $data['status'];

            if ($data['status'] === 'cancelled') {
                $booking->cancelled_at = now();
            }

            $booking->save();

            return response()->json([
                'message' => 'Booking status updated.',
                'data' => $booking,
            ]);
        });
    }
}
