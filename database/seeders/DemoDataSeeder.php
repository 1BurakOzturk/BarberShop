<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\ExpenseEntry;
use App\Models\IncomeEntry;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $barbers = User::role('barber')->get();
        $customer = User::role('customer')->first();
        $services = Service::all();

        // Create 10 sample appointments spread across past and future dates
        $appointments = [];

        // Past appointments (completed / cancelled)
        for ($i = 0; $i < 6; $i++) {
            $barber = $barbers->random();
            $service = $services->random();
            $date = Carbon::now()->subDays(rand(1, 14));
            $hour = rand(10, 17);
            $startAt = $date->copy()->setTime($hour, 0);
            $endAt = $startAt->copy()->addMinutes($service->duration_minutes);

            $status = $i < 5 ? 'completed' : 'cancelled';

            $appointment = Appointment::create([
                'customer_id' => $customer->id,
                'barber_id' => $barber->id,
                'service_id' => $service->id,
                'start_at' => $startAt,
                'end_at' => $endAt,
                'status' => $status,
                'customer_note' => $i === 0 ? 'Short on the sides, longer on top please.' : null,
            ]);

            $appointments[] = $appointment;

            // Auto-create income for completed appointments
            if ($status === 'completed') {
                IncomeEntry::create([
                    'source_type' => 'appointment',
                    'appointment_id' => $appointment->id,
                    'amount' => $service->price,
                    'occurred_at' => $startAt->toDateString(),
                    'note' => "Service: {$service->name} by {$barber->name}",
                ]);
            }
        }

        // Future appointments (pending / confirmed)
        for ($i = 0; $i < 4; $i++) {
            $barber = $barbers[$i % 2];
            $service = $services->random();
            $date = Carbon::now()->addDays(rand(1, 7));
            $hour = rand(10, 16);
            $startAt = $date->copy()->setTime($hour, 0);
            $endAt = $startAt->copy()->addMinutes($service->duration_minutes);

            Appointment::create([
                'customer_id' => $customer->id,
                'barber_id' => $barber->id,
                'service_id' => $service->id,
                'start_at' => $startAt,
                'end_at' => $endAt,
                'status' => $i < 2 ? 'pending' : 'confirmed',
                'customer_note' => $i === 1 ? 'I want the same style as last time.' : null,
            ]);
        }

        // Manual income entries
        IncomeEntry::create([
            'source_type' => 'manual',
            'amount' => 500.00,
            'occurred_at' => Carbon::now()->subDays(3)->toDateString(),
            'note' => 'Product sales — hair gel and shampoo',
        ]);

        IncomeEntry::create([
            'source_type' => 'manual',
            'amount' => 200.00,
            'occurred_at' => Carbon::now()->subDays(7)->toDateString(),
            'note' => 'Tips collected',
        ]);

        // Expense entries
        $expenses = [
            ['category' => 'rent',      'amount' => 5000.00, 'occurred_at' => Carbon::now()->startOfMonth()->toDateString(), 'note' => 'Monthly shop rent'],
            ['category' => 'supplies',   'amount' => 800.00,  'occurred_at' => Carbon::now()->subDays(5)->toDateString(),     'note' => 'Shampoo, conditioner, gel stock'],
            ['category' => 'utilities',  'amount' => 350.00,  'occurred_at' => Carbon::now()->subDays(2)->toDateString(),     'note' => 'Electricity and water bill'],
            ['category' => 'equipment',  'amount' => 1200.00, 'occurred_at' => Carbon::now()->subDays(10)->toDateString(),    'note' => 'New clipper set'],
            ['category' => 'salary',     'amount' => 8000.00, 'occurred_at' => Carbon::now()->startOfMonth()->toDateString(), 'note' => 'Barber salaries for the month'],
        ];

        foreach ($expenses as $expense) {
            ExpenseEntry::create($expense);
        }
    }
}
