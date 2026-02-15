<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\BarberDayOff;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Step 1 & 2: Show booking form
     * - If service_id not present, show service selection
     * - If barber_id not present, show barber selection
     * - If date not present, show date picker
     * - If all present, show summary & confirm
     */
    public function create(Request $request)
    {
        // Step 1: Select Service
        if (!$request->has('service_id')) {
            $services = Service::active()->get();
            return view('booking.step1_service', compact('services'));
        }
        
        $service = Service::active()->findOrFail($request->service_id);

        // Step 2: Select Barber
        if (!$request->has('barber_id')) {
            $barbers = User::role('barber')->get();
            return view('booking.step2_barber', compact('service', 'barbers'));
        }

        $barber = User::role('barber')->findOrFail($request->barber_id);

        // Step 3: Select Date & Time
        // We'll use a single view for picking date, and fetch slots via AJAX or just form submit to reload
        // Let's keep it simple: Show calendar/date picker, user picks date -> reload page with slots?
        // Or simpler: Show next 7 days availability?
        
        $date = $request->input('date', now()->format('Y-m-d'));
        $selectedDate = Carbon::parse($date);
        
        // Generate Slots
        $slots = $this->generateSlots($barber, $service, $selectedDate);

        return view('booking.step3_datetime', compact('service', 'barber', 'selectedDate', 'slots'));
    }

    /**
     * Step 4: Confirm Booking details and add note
     */
    public function showConfirm(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'barber_id' => 'required|exists:users,id',
            'start_at' => 'required|date|after:now',
        ]);

        $service = Service::findOrFail($request->service_id);
        $barber = User::findOrFail($request->barber_id);
        $startAt = Carbon::parse($request->start_at);
        $endAt = $startAt->copy()->addMinutes($service->duration_minutes);

        return view('booking.step4_confirm', compact('service', 'barber', 'startAt', 'endAt'));
    }

    /**
     * Handle the booking submission
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'barber_id' => 'required|exists:users,id',
            'start_at' => 'required|date|after:now',
            'customer_note' => 'nullable|string|max:500',
        ]);

        $service = Service::findOrFail($request->service_id);
        $barber = User::findOrFail($request->barber_id);
        $startAt = Carbon::parse($request->start_at);
        $endAt = $startAt->copy()->addMinutes($service->duration_minutes);

        // 1. Check if barber is available (double check against race conditions)
        if (!$this->isSlotAvailable($barber, $startAt, $endAt)) {
            return back()->withErrors(['start_at' => 'This time slot is no longer available. Please choose another.']);
        }

        // 2. Create Appointment
        $appointment = Appointment::create([
            'customer_id' => Auth::id(),
            'barber_id' => $barber->id,
            'service_id' => $service->id,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'status' => 'confirmed', // Auto-confirm for MVP
            'customer_note' => $request->customer_note,
        ]);

        return redirect()->route('my-appointments')
            ->with('success', 'Appointment booked successfully!');
    }

    /**
     * Customer's appointment list
     */
    public function index()
    {
        $appointments = Auth::user()->customerAppointments()
            ->with(['barber', 'service'])
            ->orderBy('start_at', 'desc')
            ->get();

        return view('booking.my_appointments', compact('appointments'));
    }

    /**
     * Cancel an appointment
     */
    public function cancel(Appointment $appointment)
    {
        // Policy check: user owns this appointment
        if ($appointment->customer_id !== Auth::id()) {
            abort(403);
        }

        if (!$appointment->canBeCancelled()) {
            return back()->with('error', 'Appointment cannot be cancelled.');
        }

        $appointment->update(['status' => 'cancelled']);

        return back()->with('success', 'Appointment cancelled.');
    }

    // ── Helper Methods ────────────────────────────────────────────────

    private function generateSlots(User $barber, Service $service, Carbon $date)
    {
        // Business Hours: 10:00 - 19:00
        $startHour = 10;
        $endHour = 19;
        
        $slots = [];
        
        // Check if barber has day off
        $isDayOff = $barber->daysOff()
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->exists();

        if ($isDayOff) {
            return []; // No slots available
        }

        // Start generating 30-min intervals (or based on service duration?)
        // Better: distinct start times every 30 mins
        $interval = 30; 
        
        $current = $date->copy()->setTime($startHour, 0);
        $endTime = $date->copy()->setTime($endHour, 0);

        // Get existing appointments for this barber on this day
        $existingAppointments = $barber->barberAppointments()
            ->active()
            ->whereDate('start_at', $date)
            ->get();

        while ($current->lt($endTime)) {
            // Calculate potential end time for this slot
            $slotEnd = $current->copy()->addMinutes($service->duration_minutes);

            // If slot ends after closing time, stop
            if ($slotEnd->gt($endTime)) {
                break;
            }

            // Must be in future
            if ($current->isPast()) {
                $current->addMinutes($interval);
                continue;
            }

            // Check overlap
            $isOverlap = false;
            foreach ($existingAppointments as $app) {
                // Overlap formula: (StartA < EndB) and (EndA > StartB)
                if ($current->lt($app->end_at) && $slotEnd->gt($app->start_at)) {
                    $isOverlap = true;
                    break;
                }
            }

            if (!$isOverlap) {
                $slots[] = $current->copy();
            }

            $current->addMinutes($interval);
        }

        return $slots;
    }

    private function isSlotAvailable(User $barber, Carbon $start, Carbon $end)
    {
        // Check day off
        $isDayOff = $barber->daysOff()
            ->whereDate('start_date', '<=', $start)
            ->whereDate('end_date', '>=', $start)
            ->exists();
            
        if ($isDayOff) return false;

        // Check overlap
        return !$barber->barberAppointments()
            ->active()
            ->where(function ($query) use ($start, $end) {
                $query->where('start_at', '<', $end)
                      ->where('end_at', '>', $start);
            })
            ->exists();
    }
}
