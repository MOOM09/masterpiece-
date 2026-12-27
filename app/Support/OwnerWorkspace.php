<?php

namespace App\Support;

use App\Models\Owner;

class OwnerWorkspace
{
    public static function options(Owner $owner): array
    {
        $options = [];
        foreach (['hotel' => 'hotels', 'restaurant' => 'restaurants'] as $type => $relation) {
            foreach ($owner->{$relation}()->where('approval_status', 'approved')->whereNull('external_provider')->whereNull('external_id')->get() as $item) {
                $options[$type.':'.$item->id] = ['type' => $type, 'id' => $item->id, 'name' => PublicContent::text($item->name)];
            }
        }

        return $options;
    }

    public static function current(Owner $owner): ?array
    {
        if (! app()->bound('request') || ! request()->hasSession() || (int) request()->user()?->id !== (int) $owner->user_id) {
            return null;
        }
        $options = self::options($owner);
        $key = request()->session()->get('owner_workspace.'.$owner->id);

        return is_string($key) ? ($options[$key] ?? null) : null;
    }

    public static function scope($query, Owner $owner)
    {
        if ($selected = self::current($owner)) {
            $query->where('booking_type', $selected['type'])->where($selected['type'].'_id', $selected['id']);
        }

        elseif (app()->bound('request') && request()->hasSession() && (int) request()->user()?->id === (int) $owner->user_id && request()->session()->get('owner_workspace.'.$owner->id) === 'other') {
            $query->whereNotIn('booking_type', ['hotel', 'restaurant']);
        }

        return $query;
    }
}
