<?php

namespace App\Services\AI;

use App\Models\Owner;
use App\Models\Payment;
use App\Models\Review;
use App\Support\PartnerAccess;
use Illuminate\Http\Request;

class OwnerOverview
{
    public function build(Owner $owner, Request $request): array
    {
        $filters = $request->validate(['range' => 'nullable|in:day,week,month,year', 'facility' => 'nullable|string|max:80']);
        $range = $filters['range'] ?? 'month';
        $facility = $filters['facility'] ?? 'all';
        $options = ['all' => __('All establishments')];
        $scopes = [];
        foreach (['hotel' => 'hotels', 'restaurant' => 'restaurants', 'tour_guide' => 'tourGuides'] as $type => $relation) {
            foreach ($owner->{$relation}()->where('approval_status', 'approved')->get() as $item) {
                $key = $type.':'.$item->id;
                $options[$key] = __($type).' — '.($type === 'tour_guide' ? trim($item->first_name.' '.$item->last_name) : \App\Support\PublicContent::text($item->name));
                $scopes[$key] = [$type, $type.'_id', $item->id];
            }
        }
        if ($selected = \App\Support\OwnerWorkspace::current($owner)) {
            $facility = $selected['type'].':'.$selected['id'];
            $options = [$facility => $selected['name']];
        }
        abort_unless(isset($options[$facility]), 403);
        $base = PartnerAccess::bookings($owner);
        if (isset($scopes[$facility])) {
            [$type, $column, $id] = $scopes[$facility];
            $base->where('booking_type', $type)->where($column, $id);
        }
        $now = now('Asia/Amman');
        $from = match ($range) {
            'day' => $now->copy()->startOfDay(),
            'week' => $now->copy()->startOfWeek(),
            'year' => $now->copy()->startOfYear(),
            default => $now->copy()->startOfMonth(),
        };
        $previous = match ($range) {
            'day' => $from->copy()->subDay(),
            'week' => $from->copy()->subWeek(),
            'year' => $from->copy()->subYear(),
            default => $from->copy()->subMonthNoOverflow(),
        };
        $zone = config('app.timezone');
        $start = $from->copy()->timezone($zone);
        $end = $now->copy()->timezone($zone);
        $bookings = (clone $base)->where('created_at', '>=', $start)->where('created_at', '<=', $end);
        $statuses = (clone $bookings)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status')->all();
        $payments = Payment::query()->whereIn('booking_id', (clone $base)->select('id'))->whereIn('status', ['paid', 'refunded', 'partially_refunded'])->with('booking:id,commission_bps');
        $money = PartnerAccess::money((clone $payments)->whereBetween('paid_at', [$start, $end])->lazyById(200));
        $prior = PartnerAccess::money((clone $payments)->where('paid_at', '>=', $previous->timezone($zone))->where('paid_at', '<', $start)->lazyById(200));
        $bucket = fn ($date) => $date->copy()->timezone('Asia/Amman')->format(match ($range) {'day' => 'H', 'year' => 'Y-m', default => 'Y-m-d'});
        $series = [];
        for ($cursor = $from->copy(); $cursor <= $now; $cursor = match ($range) {'day' => $cursor->addHour(), 'year' => $cursor->addMonth(), default => $cursor->addDay()}) {
            $series[$bucket($cursor)] = ['label' => $cursor->locale(app()->getLocale())->translatedFormat(match ($range) {'day' => 'H:i', 'year' => 'M', default => 'd M'}), 'count' => 0, 'money' => []];
        }
        foreach ((clone $bookings)->select('id', 'created_at')->lazyById(200) as $booking) {
            $key = $bucket($booking->created_at);
            if (isset($series[$key])) $series[$key]['count']++;
        }
        foreach ((clone $payments)->whereBetween('paid_at', [$start, $end])->lazyById(200) as $payment) {
            $key = $bucket($payment->paid_at);
            if (!isset($series[$key])) continue;
            $currency = $payment->currency;
            $series[$key]['money'][$currency] = ($series[$key]['money'][$currency] ?? 0) + PartnerAccess::money([$payment])[$currency]['net'];
        }
        $rating = Review::where('is_active', true)->whereIn('booking_id', (clone $bookings)->where('status', 'completed')->select('id'))->avg('rating');
        $recent = (clone $bookings)->latest()->limit(6)->get();
        return compact('range', 'facility', 'options', 'statuses', 'money', 'prior', 'series', 'rating', 'recent');
    }
}
