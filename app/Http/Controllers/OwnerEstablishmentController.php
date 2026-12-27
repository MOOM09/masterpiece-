<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Governorate;
use App\Models\Hotel;
use App\Models\Owner;
use App\Models\OwnerEstablishmentApplication as Application;
use App\Models\Restaurant;
use App\Models\User;
use App\Services\HotelbedsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OwnerEstablishmentController extends Controller
{
    public static function rules(): array
    {
        return [
            'type' => ['required', Rule::in(array_keys(Application::TYPES))],
            'name' => 'required|string|max:255',
            'governorate_id' => ['required', 'integer', Rule::exists('governorates', 'id')->where('is_active', true)],
            'address' => 'required|string|max:500',
            'description' => 'required|string|max:5000',
            'license_reference' => 'required|string|max:100',
        ];
    }

    public static function validateDestination(array $data): void
    {
        $slugs = match ($data['type']) {
            'hotel' => array_keys(HotelbedsService::LOCATIONS),
            'restaurant' => ['amman', 'maan', 'aqaba'],
            default => null,
        };
        if ($slugs !== null && ! Governorate::whereKey($data['governorate_id'])->whereIn('slug', $slugs)->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages(['governorate_id' => __('Unsupported destination.')]);
        }
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isOwner() && $request->user()->owner, 403);
        $data = $request->validate(self::rules());
        self::validateDestination($data);
        DB::transaction(function () use ($request, $data) {
            $owner = Owner::where('user_id', $request->user()->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($owner->approval_status, ['approved', 'rejected'], true), 403);
            $initial = $owner->approval_status === 'rejected';
            $owner->establishmentApplications()->create($data + ['locale' => app()->getLocale(), 'initial' => $initial]);
            if ($initial) {
                $owner->forceFill(['approval_status' => 'pending', 'business_name' => $data['name'], 'rejection_reason' => null, 'reviewed_at' => null, 'reviewed_by' => null])->save();
            }
        });

        return redirect()->route('owner.dashboard', ['section' => 'facilities'])->with('status', __('Application submitted for administrator approval.'));
    }

    public function index()
    {
        $applications = Application::with(['owner.user', 'governorate'])->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")->latest()->paginate(30);

        return view('admin.owner-applications', compact('applications'));
    }

    public function review(Request $request, Application $application)
    {
        $data = $request->validate(['status' => 'required|in:approved,rejected', 'rejection_reason' => 'nullable|required_if:status,rejected|string|max:2000']);
        DB::transaction(function () use ($request, $application, $data) {
            $owner = Owner::whereKey($application->owner_id)->lockForUpdate()->firstOrFail();
            $entry = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            abort_unless($entry->status === 'pending', 409);
            $user = User::findOrFail($owner->user_id);
            abort_unless($user->isOwner() && $user->is_active, 409);
            if ($data['status'] === 'approved') {
                abort_unless($user->isFullyVerified() && ($entry->initial ? $owner->approval_status === 'pending' : $owner->approval_status === 'approved'), 409);
                self::validateDestination($entry->toArray());
                $local = $entry->locale;
                $fields = ['owner_id' => $owner->id, 'name' => [$local => $entry->name], 'description' => [$local => $entry->description], 'is_active' => false, 'approval_status' => 'approved'];
                $record = match ($entry->type) {
                    'hotel' => new Hotel,
                    'restaurant' => new Restaurant,
                    default => new Company,
                };
                $fields += $record instanceof Company
                    ? ['type' => $entry->type]
                    : ['governorate_id' => $entry->governorate_id, 'address' => [$local => $entry->address]];
                $record->forceFill($fields)->save();
                $entry->record_id = $record->id;
            }
            $decision = ['reviewed_by' => $request->user()->id, 'reviewed_at' => now(), 'rejection_reason' => $data['status'] === 'rejected' ? $data['rejection_reason'] : null];
            $entry->forceFill($decision + ['status' => $data['status']])->save();
            if ($entry->initial) {
                $owner->forceFill($decision + ['approval_status' => $data['status']])->save();
            }
        });

        return back()->with('status', __('Application reviewed.'));
    }
}
