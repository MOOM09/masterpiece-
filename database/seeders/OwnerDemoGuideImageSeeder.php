<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class OwnerDemoGuideImageSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            throw new \RuntimeException('Local demo only.');
        }
        $owner = User::where('email', 'vj-guide-demo-1@example.invalid')->firstOrFail()->owner;
        $guide = $owner->tourGuides()->whereNotNull('demo_key')->firstOrFail();
        $guide->update(['images' => ['images/demo/demo-guide.webp']]);
    }
}
