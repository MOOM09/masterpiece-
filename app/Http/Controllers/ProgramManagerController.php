<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Company;
use App\Models\ProgramDeparture;
use App\Models\TourismProgram;
use App\Support\PublicContent;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProgramManagerController extends Controller
{
    private function authorizeManager(Request $r): void
    {
        $u = $r->user();
        abort_unless($u->is_active && ($u->isAdmin() || ($u->isOwner() && $u->isFullyVerified() && $u->owner?->approval_status === 'approved')), 403);
    }

    private function companies(Request $r)
    {
        $this->authorizeManager($r);
        $q = PublicContent::approved(Company::query())->where('type', 'tourism');
        if (! $r->user()->isAdmin()) {
            $q->where('owner_id', $r->user()->owner->id);
        }

        return $q;
    }

    private function program(Request $r, TourismProgram $p): void
    {
        abort_unless($this->companies($r)->whereKey($p->company_id)->exists(), 404);
    }

    public function index(Request $r)
    {
        $this->authorizeManager($r);
        if (! $r->user()->isAdmin()) {
            abort_unless($r->user()->owner->portalCapabilities()['programs'], 403);
        }
        $companies = $this->companies($r)->get();
        $programs = TourismProgram::whereIn('company_id', $companies->pluck('id'))->with(['company', 'activities', 'departures'])->latest()->paginate(10)->withQueryString();
        $bookings = Booking::where('booking_type', 'tourism_program')->whereHas('tourismProgram', fn ($q) => $q->whereIn('company_id', $companies->pluck('id')))->with('tourismProgram')->latest()->paginate(15, ['*'], 'booking_page')->withQueryString();

        return view('public.pages.program-manager', compact('companies', 'programs', 'bookings'));
    }

    public function company(Request $r)
    {
        $this->authorizeManager($r);
        abort_unless($r->user()->isAdmin(), 403);
        $d = $r->validate(['name' => 'required|string|max:255', 'email' => 'nullable|email|max:255', 'website' => 'nullable|url:http,https|max:500']);
        $c = new Company(['name' => ['en' => $d['name']], 'type' => 'tourism', 'email' => $d['email'] ?? null, 'website_url' => $d['website'] ?? null, 'is_active' => true]);
        $c->forceFill(['owner_id' => $r->user()->isAdmin() ? null : $r->user()->owner->id, 'approval_status' => 'approved'])->save();

        return back()->with('status', 'Company published.');
    }

    private function data(Request $r): array
    {
        $d = $r->validate([
            'company_id' => 'required|integer', 'name' => 'required|string|max:255', 'description' => 'required|string|max:10000',
            'duration_days' => 'required|integer|min:1|max:14', 'price_per_person' => 'required|numeric|min:1|max:10000|decimal:0,2',
            'capacity' => 'required|integer|min:1|max:100', 'destinations' => 'required|array|min:1|max:3',
            'destinations.*' => 'distinct|in:amman,maan,aqaba', 'inclusions' => 'nullable|array|max:5',
            'inclusions.*' => 'distinct|in:transport,hotel,meals,guide,activities', 'image' => 'nullable|url:http,https|max:2048', 'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'itinerary' => 'required|string|max:20000', 'is_active' => 'required|boolean',
        ]);
        abort_unless($this->companies($r)->whereKey($d['company_id'])->exists(), 403);
        $rows = [];
        $orders = [];
        foreach (preg_split('/\R/u', trim($d['itinerary'])) as $line) {
            if (trim($line) === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line, 4));
            if (count($parts) !== 4 || ! ctype_digit($parts[0]) || (int) $parts[0] < 1 || (int) $parts[0] > $d['duration_days']
                || ! in_array($parts[1], $d['destinations'], true) || $parts[2] === '' || mb_strlen($parts[2]) > 255 || $parts[3] === '') {
                throw ValidationException::withMessages(['itinerary' => 'Each line must be: day | destination slug | activity | description. Use selected destinations and valid day numbers.']);
            }
            $day = (int) $parts[0];
            $orders[$day] = ($orders[$day] ?? 0) + 1;
            $rows[] = ['day_number' => $day, 'activity_order' => $orders[$day], 'destination' => $parts[1], 'name' => ['en' => $parts[2]], 'description' => ['en' => $parts[3]]];
        }
        if (count($orders) !== (int) $d['duration_days'] || count($rows) > 100 || array_diff($d['destinations'], array_column($rows, 'destination'))) {
            throw ValidationException::withMessages(['itinerary' => 'Include at least one activity on each day and in each selected destination (maximum 100 activities).']);
        }

        return [$d, $rows];
    }

    public function save(Request $r, ?TourismProgram $program = null)
    {
        $this->authorizeManager($r);
        if ($program?->exists) {
            $this->program($r, $program);
        }
        [$d,$rows] = $this->data($r);
        DB::transaction(function () use ($r, $program, $d, $rows) {
            $p = $program?->exists ? TourismProgram::lockForUpdate()->findOrFail($program->id) : new TourismProgram;
            if ($p->exists) {
                $this->program($r, $p);
                abort_if(! $r->user()->isAdmin() && $p->approval_status === 'rejected', 409, 'Contact admin before republishing a rejected program.');
                abort_if($p->departures()->exists() && ((int) $p->company_id !== (int) $d['company_id'] || (int) $p->duration_days !== (int) $d['duration_days']), 409, 'Company and duration cannot change once departures exist.');
                abort_if($p->bookings()->whereIn('status', ['pending', 'confirmed'])->where('ends_at', '>', now())->exists(), 409, 'Active reservations exist. Keep the promised itinerary and inclusions unchanged.');
            }
            if ($r->hasFile('photo')) {
                $d['image'] = 'storage/'.$r->file('photo')->store('facility-photos', 'public');
            }
            $p->forceFill(['company_id' => $d['company_id'], 'name' => array_replace($p->name ?? [], ['en' => $d['name']]),
                'description' => array_replace($p->description ?? [], ['en' => $d['description']]),
                'duration_days' => $d['duration_days'], 'price_per_person' => $d['price_per_person'], 'capacity' => $d['capacity'],
                'images' => filled($d['image'] ?? null) ? [$d['image']] : ($p->images ?? []), 'destinations' => $d['destinations'],
                'inclusions' => $d['inclusions'] ?? [], 'is_active' => $d['is_active'], 'approval_status' => 'approved'])->save();
            $keep = [];
            foreach ($rows as $row) {
                $a = $p->activities()->where('day_number', $row['day_number'])->where('activity_order', $row['activity_order'])->first();
                if ($a) {
                    foreach (['name', 'description'] as $field) {
                        $row[$field] = array_replace($a->$field ?? [], $row[$field]);
                    }
                    $a->update($row);
                } else {
                    $a = $p->activities()->create($row);
                }
                $keep[] = $a->id;
            }
            $p->activities()->whereNotIn('id', $keep)->delete();
        });

        return back()->with('status', 'Program saved.');
    }

    public function departure(Request $r, TourismProgram $program)
    {
        $this->program($r, $program);
        $d = $r->validate(['starts_at' => 'required|date_format:Y-m-d\TH:i',
            'capacity' => 'required|integer|min:1|max:100', 'price_per_person' => 'required|numeric|min:1|max:10000|decimal:0,2']);
        DB::transaction(function () use ($program, $d) {
            $p = TourismProgram::lockForUpdate()->findOrFail($program->id);
            abort_unless($p->destinations && $p->activities()->exists(), 422, 'Complete the itinerary first.');
            $start = Carbon::createFromFormat('Y-m-d\TH:i', $d['starts_at'], 'Asia/Amman')->setSecond(0);
            abort_unless($start->gt(now()->addHours(2)), 422, 'Choose a departure more than two hours in the future.');
            // Fixed local start; day trips end 8 hours later, multi-day trips at 17:00 on the last day.
            $end = $p->duration_days === 1 ? $start->copy()->addHours(8) : $start->copy()->addDays($p->duration_days - 1)->setTime(17, 0);
            $start->setTimezone(config('app.timezone'));
            $end->setTimezone(config('app.timezone'));
            abort_if($p->departures()->where('starts_at', $start)->exists(), 409, 'This departure already exists.');
            $p->departures()->create(['starts_at' => $start, 'ends_at' => $end, 'capacity' => $d['capacity'], 'price_per_person' => $d['price_per_person'], 'is_active' => true]);
        });

        return back()->with('status', 'Fixed departure added.');
    }

    public function updateDeparture(Request $r, TourismProgram $program, ProgramDeparture $departure)
    {
        $this->program($r, $program);
        abort_unless((int) $departure->tourism_program_id === (int) $program->id, 404);
        $d = $r->validate(['capacity' => 'required|integer|min:1|max:100', 'price_per_person' => 'required|numeric|min:1|max:10000|decimal:0,2', 'is_active' => 'required|boolean']);
        DB::transaction(function () use ($departure, $d) {
            $p = TourismProgram::lockForUpdate()->findOrFail($departure->tourism_program_id);
            $dep = ProgramDeparture::lockForUpdate()->findOrFail($departure->id);
            abort_if($dep->starts_at->isPast(), 409, 'Past departures cannot be edited.');
            $used = (int) Booking::where('program_departure_id', $dep->id)->whereIn('status', ['pending', 'confirmed', 'completed'])->lockForUpdate()->get(['party_size'])->sum('party_size');
            abort_if($d['capacity'] < $used,409,'Capacity cannot be lower than existing reserved seats.');
            $dep->update($d);
        });

        return back()->with('status','Departure updated. Existing booking prices are unchanged.');
    }
}
