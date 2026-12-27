<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class OwnerAccountController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isOwner() && $user->is_active, 403);
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
        $old = $user->avatar;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('owner-avatars', 'public');
            abort_unless($path, 503);
            $user->avatar = $path;
        }
        $user->fill(['first_name' => $data['first_name'], 'last_name' => $data['last_name']]);
        $user->save();
        if ($request->hasFile('photo') && is_string($old) && str_starts_with($old, 'owner-avatars/') && !str_contains($old, '..')) {
            Storage::disk('public')->delete($old);
        }
        return back()->with('status', __('Profile updated.'));
    }

    public function password(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isOwner() && $user->is_active, 403);
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        $user->forceFill(['password' => $data['password']])->save();
        $request->session()->regenerate();
        return back()->with('status', __('Password updated.'));
    }
}
