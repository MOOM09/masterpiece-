<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OwnerWebsite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerSiteManagementController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,disabled,published,expired',
        ]);

        $query = OwnerWebsite::query()->with('owner.user');

        if (! empty($data['search'])) {
            $search = $data['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%')
                    ->orWhereHas('owner', fn ($owner) => $owner->where('business_name', 'like', '%'.$search.'%'));
            });
        }

        match ($data['status'] ?? null) {
            'active' => $query->where('is_active', true),
            'disabled' => $query->where('is_active', false),
            'published' => $query->where('is_published', true),
            'expired' => $query->whereNotNull('trial_started_at')
                ->where('trial_ends_at', '<=', now())
                ->where(fn ($q) => $q->whereNull('paid_until')
                    ->orWhere('paid_until', '<=', now())),
            default => null,
        };

        return view('site-studio.admin', [
            'websites' => $query->latest()->paginate(20)->withQueryString(),
            'plans' => config('site_studio.plans'),
            'currency' => config('site_studio.currency'),
        ]);
    }

    public function toggle(OwnerWebsite $website)
    {
        DB::transaction(function () use ($website) {
            $locked = OwnerWebsite::query()
                ->whereKey($website->id)
                ->lockForUpdate()
                ->firstOrFail();

            $locked->is_active = ! $locked->is_active;
            $locked->save();
        });

        return back()->with('success', 'Website status updated.');
    }

    public function renew(Request $request, OwnerWebsite $website)
    {
        $data = $request->validate([
            'months' => 'required|integer|in:1,3,6,12',
            'payment_confirmed' => 'required|accepted',
        ]);

        DB::transaction(function () use ($website, $data) {
            $locked = OwnerWebsite::query()
                ->whereKey($website->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($locked->trial_started_at, 422);

            $base = now();

            foreach ([$locked->trial_ends_at, $locked->paid_until] as $date) {
                if ($date && $date->gt($base)) {
                    $base = $date->copy();
                }
            }

            $locked->paid_until = $base->addMonthsNoOverflow(
                (int) $data['months']
            );

            $locked->save();
        });

        return back()->with('success', 'Subscription renewed.');
    }
}
