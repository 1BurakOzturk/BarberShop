<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $ownerRole = Role::create(['name' => 'owner']);
        $barberRole = Role::create(['name' => 'barber']);
        $customerRole = Role::create(['name' => 'customer']);

        // Create Owner user
        $owner = User::create([
            'name' => 'Burak (Owner)',
            'email' => 'owner@barbershop.test',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $owner->assignRole($ownerRole);

        // Create Barber users
        $barber1 = User::create([
            'name' => 'Ahmet Kuaför',
            'email' => 'barber1@barbershop.test',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $barber1->assignRole($barberRole);

        $barber2 = User::create([
            'name' => 'Mehmet Usta',
            'email' => 'barber2@barbershop.test',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $barber2->assignRole($barberRole);

        // Create Customer user
        $customer = User::create([
            'name' => 'Ali Müşteri',
            'email' => 'customer@barbershop.test',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $customer->assignRole($customerRole);
    }
}
