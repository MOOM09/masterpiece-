<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class OwnerDemoImagesSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            throw new \RuntimeException('Local demo only.');
        }

        $owner = User::where('email', 'owner-demo@example.invalid')->firstOrFail()->owner;
        $hotel = $owner->hotels()->where('name->en', 'Demo Amman Hotel')->whereNull('external_provider')->firstOrFail();
        $hotel->update(['images' => ['images/demo/demo-hotel.webp']]);
        foreach ([['Single Room',1,10,35],['Double Room',2,15,55],['Deluxe Room',3,8,85],['Family Suite',4,5,120]] as [$name,$adults,$stock,$price]) {
            $hotel->rooms()->firstOrCreate(['name'=>$name], ['max_adults'=>$adults,'stock'=>$stock,'nightly_price'=>$price,'currency'=>'JOD','board'=>'ROOM ONLY','is_active'=>true]);
        }
        $owner->restaurants()->where('name->en', 'Demo Jordan Restaurant')->whereNull('external_provider')->firstOrFail()->update(['images' => ['images/demo/demo-restaurant.jpg']]);
    }
}
