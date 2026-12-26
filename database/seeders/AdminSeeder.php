<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        $phone = env('ADMIN_PHONE');

        if (! $email || ! $password || ! $phone) {
            throw new RuntimeException('Missing admin credentials.');
        }

        if (User::where('email', $email)->exists()) {
            return;
        }

        $admin = new User;

        $admin->first_name = 'Super';
        $admin->last_name = 'Admin';
        $admin->email = $email;
        $admin->phone = $phone;
        $admin->country = 'JO';
        $admin->password = Hash::make($password);
        $admin->role = 'admin';
        $admin->is_active = true;
        $admin->email_verified_at = now();
        $admin->phone_verified_at = now();
        $admin->preferred_language = 'en';

        $admin->save();
    }
}
