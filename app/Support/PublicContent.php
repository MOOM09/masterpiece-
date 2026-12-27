<?php

namespace App\Support;

use App\Models\Event;
use App\Models\Place;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class PublicContent
{
    public static function text(mixed $value): string
    {
        if (is_array($value)) {
            $value = $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? $value['fr'] ?? '';
        }

        return is_string($value) ? $value : '';
    }

    public static function url(mixed $url): ?string
    {
        return is_string($url) && preg_match('~^https?://~i', $url)
            && filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
    }

    public static function image(mixed $images, string $fallback = 'images/petra.webp'): string
    {
        foreach (is_array($images) ? $images : [] as $image) {
            if ($url = self::url($image)) {
                return $url;
            }
            if (! is_string($image)) {
                continue;
            }
            $path = ltrim($image, '/');
            if (str_starts_with($path, 'public/')) {
                $path = substr($path, 7);
            }
            if (! str_contains($path, '..') && preg_match('~^(images|storage|visit-jordan)/[A-Za-z0-9_ ./-]+$~', $path)) {
                return SiteImage::url($path);
            }
        }

        return SiteImage::url($fallback);
    }

    public static function approved(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('approval_status', 'approved')
            ->where(function (Builder $q) {
                $q->whereNull('owner_id')->orWhereHas('owner', function (Builder $owner) {
                    $owner->where('approval_status', 'approved')
                        ->whereHas('user', fn (Builder $user) => $user->where('is_active', true)
                            ->where('role', 'owner')->whereNotNull('email_verified_at')->whereNotNull('phone_verified_at'));
                });
            });
    }

    public static function places(): Builder
    {
        return Place::query()->where('is_active', true)->with('governorate')
            ->whereHas('governorate', fn (Builder $q) => $q->where('is_active', true));
    }

    public static function events(): Builder
    {
        return Event::query()->where('is_active', true)
            ->whereHas('governorate', fn (Builder $q) => $q->where('is_active', true))
            ->with(['governorate', 'categories' => fn ($q) => $q->where('event_categories.is_active', true)]);
    }

    public static function dateRange(Event $event): string
    {
        $date = $event->start_date?->copy()->locale(app()->getLocale())->translatedFormat('j M Y') ?? '';
        if ($event->end_date && $event->end_date->ne($event->start_date)) {
            $date .= ' – '.$event->end_date->copy()->locale(app()->getLocale())->translatedFormat('j M Y');
        }

        return $date;
    }

    public static function searchTerm(mixed $value): string
    {
        return is_string($value) ? Str::limit(trim($value), 100, '') : '';
    }

    public static function searchName(Builder $q, string $search): Builder
    {
        if ($search !== '') {
            $q->where(function (Builder $query) use ($search) {
                foreach (['en', 'ar', 'fr'] as $lang) {
                    $query->orWhere('name->'.$lang, 'like', '%'.$search.'%');
                }
            });
        }

        return $q;
    }
}
