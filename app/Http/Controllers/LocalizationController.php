<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Support\PartnerAccess;
use App\Support\TranslationFields as Fields;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocalizationController extends Controller
{
    public function language(Request $r)
    {
        $d = $r->validate(['locale' => 'required|in:en,ar,fr']);
        $r->session()->put('visit_locale', $d['locale']);
        if ($r->user()) {
            $r->user()->forceFill(['preferred_language' => $d['locale']])->save();
        }

        return back();
    }

    private function scoped(Request $r, string $kind)
    {
        abort_unless(isset(Fields::MODELS[$kind]), 404);
        [$class] = Fields::MODELS[$kind];
        $u = $r->user();
        abort_unless($u->is_active && $u->isFullyVerified(), 403);
        if ($u->isAdmin()) {
            return $class::query();
        }
        $o = PartnerAccess::owner($r);

        return match ($kind) {
            'company','hotel','restaurant','guide' => $class::where('owner_id', $o->id),
            'program' => $class::whereHas('company', fn ($q) => $q->where('owner_id', $o->id)),
            'activity' => $class::whereHas('tourismProgram.company', fn ($q) => $q->where('owner_id', $o->id)),
            'review' => $class::whereHas('booking', fn ($q) => $q->where('partner_owner_id', $o->id))->whereNotNull('owner_reply'),
            default => abort(403),
        };
    }

    public function index(Request $r)
    {
        $kinds = $r->user()->isAdmin() ? array_keys(Fields::MODELS) : ['hotel', 'restaurant', 'company', 'guide', 'program', 'activity', 'review'];
        $kind = $r->query('kind', $kinds[0]);
        abort_unless(in_array($kind, $kinds, true), 404);
        $records = $this->scoped($r, $kind)->latest('id')->paginate(10)->withQueryString();

        return view('public.pages.translation-manager', compact('kinds', 'kind', 'records'));
    }

    public function update(Request $r, string $kind, int $id)
    {
        $d = $r->validate(['field' => 'required|string', 'locale' => 'required|in:en,ar,fr', 'text' => 'required|string|max:20000']);
        DB::transaction(function () use ($r, $kind, $id, $d) {
            $m = $this->scoped($r, $kind)->lockForUpdate()->findOrFail($id);
            abort_unless(in_array($d['field'], Fields::fields($m), true) && ! ($m instanceof Review && $d['field'] === 'comment'), 403);
            Fields::capture($m, true);
            $meta = Fields::metadata($m);
            $field = $d['field'];
            $entry = $meta[$field] ?? null;
            abort_unless($entry, 422, 'Enter original content first.');
            $entry['manual'][$d['locale']] = $d['text'];
            $entry['translations'][$d['locale']] = $d['text'];
            if (count($entry['manual']) === 3) {
                $entry['pending'] = false;
            }
            $meta[$field] = $entry;
            if (! ($m instanceof Review)) {
                $m->$field = $entry['translations'];
            }
            Fields::setMetadata($m, $meta);
            $m->saveQuietly();
        });

        return back()->with('status',__('Translation saved.'));
    }
}
