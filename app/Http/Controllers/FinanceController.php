<?php

namespace App\Http\Controllers;

use App\Models\ExpenseEntry;
use App\Models\IncomeEntry;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    /**
     * Display Income Entries.
     */
    public function incomes(Request $request)
    {
        $entries = IncomeEntry::orderBy('occurred_at', 'desc')
            ->with('appointment') // Eager load appointment
            ->paginate(20)
            ->withQueryString();

        return view('owner.finance.incomes', compact('entries'));
    }

    /**
     * Store (Manual) Income Entry.
     */
    public function storeIncome(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'occurred_at' => 'required|date',
            'note' => 'nullable|string|max:255',
        ]);

        IncomeEntry::create([
            'source_type' => 'manual',
            'amount' => $request->amount,
            'occurred_at' => $request->occurred_at,
            'note' => $request->note,
        ]);

        return back()->with('success', 'Income entry added.');
    }

    /**
     * Delete Income Entry (manual only preferably, but allow all for Owner power).
     */
    public function destroyIncome(IncomeEntry $income)
    {
        $income->delete();
        return back()->with('success', 'Income entry removed.');
    }

    /**
     * Display Expense Entries.
     */
    public function expenses(Request $request)
    {
        $entries = ExpenseEntry::orderBy('occurred_at', 'desc')
            ->paginate(20)
            ->withQueryString();
            
        $categories = ExpenseEntry::categories();

        return view('owner.finance.expenses', compact('entries', 'categories'));
    }

    /**
     * Store Expense Entry.
     */
    public function storeExpense(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'occurred_at' => 'required|date',
            'note' => 'nullable|string|max:255',
        ]);

        ExpenseEntry::create($request->all());

        return back()->with('success', 'Expense entry added.');
    }

    /**
     * Delete Expense Entry.
     */
    public function destroyExpense(ExpenseEntry $expense)
    {
        $expense->delete();
        return back()->with('success', 'Expense entry removed.');
    }
}
