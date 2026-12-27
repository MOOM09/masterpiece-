<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Company, Event, Hotel, LocalFlight, Owner, OwnerEstablishmentApplication, OwnerWebsite, Payment, Place, Restaurant, Review, TourGuide, TourismProgram, User};
use App\Support\PartnerAccess;
use Illuminate\Http\Request;

class OverviewController extends Controller
{
    public function __invoke(Request $request)
    {
        $period = $request->validate(['period' => 'nullable|in:day,week,month,year'])['period'] ?? 'month';
        $now = now('Asia/Amman');
        $start = match ($period) {
            'day' => $now->copy()->startOfDay(),
            'week' => $now->copy()->startOfWeek(),
            'year' => $now->copy()->startOfYear(),
            default => $now->copy()->startOfMonth(),
        };
        $previous = match ($period) {
            'day' => $start->copy()->subDay(),
            'week' => $start->copy()->subWeek(),
            'year' => $start->copy()->subYear(),
            default => $start->copy()->subMonthNoOverflow(),
        };
        $zone = config('app.timezone');
        $range = fn ($query, $from, $to, $column = 'created_at') => $query->where($column, '>=', $from->copy()->setTimezone($zone))->where($column, '<', $to->copy()->setTimezone($zone));
        $group = fn ($query, $column) => $query->selectRaw($column.', COUNT(*) as total')->groupBy($column)->pluck('total', $column)->all();
        $bookings = $range(Booking::query(), $start, $now);
        $users = $range(User::query(), $start, $now);
        $cards = [
            'Bookings' => [(clone $bookings)->count(), $range(Booking::query(), $previous, $start)->count()],
            'New users' => [(clone $users)->count(), $range(User::query(), $previous, $start)->count()],
            'Pending applications' => [OwnerEstablishmentApplication::where('status', 'pending')->count(), null],
            'Published websites' => [OwnerWebsite::where('is_published', true)->where('is_active', true)->count(), null],
        ];
        $charts = [
            'Bookings by type' => $group(clone $bookings, 'booking_type'),
            'Bookings by status' => $group(clone $bookings, 'status'),
            'New users by role' => $group(clone $users, 'role'),
            'Owner applications' => $group(OwnerEstablishmentApplication::query(), 'status'),
            'Owner approval' => $group(Owner::query(), 'approval_status'),
            'Companies by type' => $group(Company::query(), 'type'),
        ];
        $inventory = ['Hotels' => Hotel::count(), 'Restaurants' => Restaurant::count(), 'Tour guides' => TourGuide::count(), 'Tourism programs' => TourismProgram::count(), 'Airlines' => Company::where('type', 'airline')->count(), 'Flights' => LocalFlight::count(), 'Places' => Place::count(), 'Events' => Event::count(), 'Reviews' => Review::count(), 'Users' => User::count(), 'Owners' => Owner::count(), 'Websites' => OwnerWebsite::count()];
        $payments = $range(Payment::query()->whereIn('status', ['paid', 'partially_refunded', 'refunded'])->whereHas('booking'), $start, $now, 'paid_at');
        $money = PartnerAccess::money($payments->with('booking:id,commission_bps')->lazyById(500));
        $trend = [];
        for ($i = 0; $i < 12; $i++) {
            $from = $start->copy()->addSeconds((int) floor($start->diffInSeconds($now) * $i / 12));
            $to = $start->copy()->addSeconds((int) floor($start->diffInSeconds($now) * ($i + 1) / 12));
            $trend[] = ['label' => $from->format($period === 'day' ? 'H:i' : 'd M H:i'), 'count' => $range(Booking::query(), $from, $to)->count()];
        }
        return view('dashboard', compact('period', 'cards', 'charts', 'inventory', 'money', 'trend'));
    }
}
