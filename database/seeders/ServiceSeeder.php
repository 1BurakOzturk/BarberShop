<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Classic Haircut',         'duration_minutes' => 30,  'price' => 150.00, 'description' => 'Traditional men\'s haircut with styling'],
            ['name' => 'Beard Trim',              'duration_minutes' => 20,  'price' => 100.00, 'description' => 'Professional beard shaping and trimming'],
            ['name' => 'Haircut + Beard Combo',    'duration_minutes' => 45,  'price' => 220.00, 'description' => 'Full haircut with beard grooming'],
            ['name' => 'Kids Haircut',             'duration_minutes' => 20,  'price' => 100.00, 'description' => 'Haircut for children under 12'],
            ['name' => 'Buzz Cut',                 'duration_minutes' => 15,  'price' => 80.00,  'description' => 'Clean buzz cut with clippers'],
            ['name' => 'Fade Haircut',             'duration_minutes' => 40,  'price' => 180.00, 'description' => 'Modern fade with precision blending'],
            ['name' => 'Hot Towel Shave',          'duration_minutes' => 30,  'price' => 120.00, 'description' => 'Luxury straight-razor shave with hot towel'],
            ['name' => 'Hair Wash & Style',        'duration_minutes' => 25,  'price' => 80.00,  'description' => 'Shampoo, conditioning and blow-dry styling'],
            ['name' => 'Scalp Treatment',          'duration_minutes' => 35,  'price' => 200.00, 'description' => 'Deep scalp cleansing and massage'],
            ['name' => 'VIP Full Package',         'duration_minutes' => 60,  'price' => 350.00, 'description' => 'Haircut, beard, hot towel shave, and styling'],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
