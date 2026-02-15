<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\BarberDayOff;
use App\Models\IncomeEntry;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarberController extends Controller
{
    /**
     * Display barber's appointments.
     */
    public function appointments(Request $request)
    {
        $barber = Auth::user();
        
        // Filter options: 'today', 'upcoming', 'past', 'all'
        $filter = $request->input('filter', 'upcoming');

        $query = $barber->barberAppointments()
            ->with(['customer', 'service']);

        if ($filter === 'today') {
            $query->whereDate('start_at', Carbon::today())
                  ->orderBy('start_at', 'asc');
        } elseif ($filter === 'upcoming') {
            // Future appointments + today's remaining
            $query->where('start_at', '>=', Carbon::now())
                  ->orderBy('start_at', 'asc');
        } elseif ($filter === 'past') {
            $query->where('start_at', '<', Carbon::now())
                  ->orderBy('start_at', 'desc');
        } else {
            $query->orderBy('start_at', 'desc');
        }

        $appointments = $query->paginate(15)->withQueryString();

        return view('barber.appointments', compact('appointments', 'filter'));
    }

    /**
     * Update appointment status.
     */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        // Policy check: user must be the barber of this appointment
        if ($appointment->barber_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $status = $request->status;

        // If completing, ensure it's not already completed
        if ($status === 'completed' && $appointment->status !== 'completed') {
            // Auto-generate income entry
            IncomeEntry::create([
                'source_type' => 'appointment',
                'appointment_id' => $appointment->id,
                'amount' => $appointment->service->price,
                'occurred_at' => $appointment->start_at->toDateString(), // Income date = appointment date
                'note' => "Service: {$appointment->service->name} for {$appointment->customer->name}",
            ]);
        }

        // If cancelling, and previously completed, we might need to remove income
        // For MVP, allow cancellation only if income not generated or manual removal.
        // Let's keep it simple: if cancelled after completed, delete income.
        if ($status === 'cancelled' && $appointment->status === 'completed') {
            IncomeEntry::where('appointment_id', $appointment->id)->delete();
        }

        $appointment->update(['status' => $status]);

        return back()->with('success', "Appointment marked as {$status}.");
    }

    /**
     * Display availability / days off.
     */
    public function availability()
    {
        $daysOff = Auth::user()->daysOff()
            ->where('end_date', '>=', Carbon::today())
            ->orderBy('start_date', 'asc')
            ->get();

        return view('barber.availability', compact('daysOff'));
    }

    /**
     * Store a new day off.
     */
    public function storeDayOff(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string|max:255',
        ]);

        // Check clear conflict with existing appointments?
        // Ideally yes, warn user. For MVP, we allow creating, but it might create double bookings if not careful.
        // Let's add simple check: if appointments exist in range, return error.
        
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);

        $hasAppointments = Auth::user()->barberAppointments()
            ->active()
            ->where(function ($query) use ($start, $end) {
                $query->whereDate('start_at', '>=', $start)
                      ->whereDate('start_at', '<=', $end);
            })
            ->exists();

        if ($hasAppointments) {
            return back()->with('error', 'Cannot add day off: You have active appointments during this period. Please cancel/reschedule them first.');
        }

        BarberDayOff::create([
            'barber_id' => Auth::id(),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
        ]);

        return back()->with('success', 'Day off added successfully.');
    }

    /**
     * Delete a day off.
     */
    public function destroyDayOff(BarberDayOff $dayOff)
    {
        if ($dayOff->barber_id !== Auth::id()) {
            abort(403);
        }

        $dayOff->delete();

        return back()->with('success', 'Day off removed.');
    }
}
