<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ExpenseEntry;
use App\Models\IncomeEntry;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Owner Dashboard / Reports
     */
    public function dashboard()
    {
        // Monthly Stats (Current Month)
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Income
        $monthlyIncome = IncomeEntry::whereBetween('occurred_at', [$startOfMonth, $endOfMonth])->sum('amount');
        
        // Expenses
        $monthlyExpenses = ExpenseEntry::whereBetween('occurred_at', [$startOfMonth, $endOfMonth])->sum('amount');
        
        // Profit
        $monthlyProfit = $monthlyIncome - $monthlyExpenses;

        // Appointments Count
        $monthlyAppointments = Appointment::whereBetween('start_at', [$startOfMonth, $endOfMonth])->count();
        $completedAppointments = Appointment::whereBetween('start_at', [$startOfMonth, $endOfMonth])
            ->where('status', 'completed')
            ->count();

        // Chart Data: Last 6 Months Income/Expense/Profit
        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $month = $date->format('M Y');
            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();
            
            $inc = IncomeEntry::whereBetween('occurred_at', [$start, $end])->sum('amount');
            $exp = ExpenseEntry::whereBetween('occurred_at', [$start, $end])->sum('amount');
            
            $chartLabels[] = '"' . $month . '"';
            $chartIncome[] = $inc;
            $chartExpense[] = $exp;
        }

        // Top Services (All time or monthly?) Let's do Monthly
        $topServices = Appointment::select('service_id', DB::raw('count(*) as total'))
            ->whereBetween('start_at', [$startOfMonth, $endOfMonth])
            ->where('status', 'completed')
            ->groupBy('service_id')
            ->orderByDesc('total')
            ->with('service')
            ->limit(5)
            ->get();

        // Top Barbers
        $topBarbers = Appointment::select('barber_id', DB::raw('count(*) as total'))
            ->whereBetween('start_at', [$startOfMonth, $endOfMonth])
            ->where('status', 'completed')
            ->groupBy('barber_id')
            ->orderByDesc('total')
            ->with('barber')
            ->limit(5)
            ->get();

        return view('owner.dashboard', compact(
            'monthlyIncome', 
            'monthlyExpenses', 
            'monthlyProfit', 
            'monthlyAppointments',
            'completedAppointments',
            'chartLabels',
            'chartIncome',
            'chartExpense',
            'topServices',
            'topBarbers'
        ));
    }
}
