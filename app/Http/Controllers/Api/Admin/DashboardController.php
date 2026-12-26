<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Company;
use App\Models\Event;
use App\Models\Governorate;
use App\Models\Hotel;
use App\Models\Owner;
use App\Models\Payment;
use App\Models\Place;
use App\Models\Restaurant;
use App\Models\Review;
use App\Models\TourGuide;
use App\Models\TourismProgram;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'statistics' => [
                'users' => User::where('role', 'user')->count(),
                'owners' => Owner::count(),
                'pending_owners' => Owner::where(
                    'approval_status', 'pending'
                )->count(),
                'governorates' => Governorate::count(),
                'places' => Place::count(),
                'events' => Event::count(),
                'hotels' => Hotel::count(),
                'restaurants' => Restaurant::count(),
                'companies' => Company::count(),
                'tour_guides' => TourGuide::count(),
                'tourism_programs' => TourismProgram::count(),
                'bookings' => Booking::count(),
                'confirmed_bookings' => Booking::where(
                    'status', 'confirmed'
                )->count(),
                'reviews' => Review::count(),

                'revenue' => Payment::whereIn('status', [
                    'paid', 'partially_refunded', 'refunded',
                ])
                    ->selectRaw(
                        'currency, SUM(amount - refunded_amount) as total'
                    )
                    ->groupBy('currency')
                    ->get(),
            ],

            'recent_bookings' => Booking::with('user')
                ->latest()->limit(5)->get(),

            'recent_users' => User::latest()
                ->limit(5)->get(),

            'recent_owners' => Owner::with('user')
                ->latest()->limit(5)->get(),
        ]);
    }
}
