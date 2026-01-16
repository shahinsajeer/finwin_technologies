<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseType;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    // Show expenses list for logged-in user
    public function index()
    {
        $expenses = Expense::with('expenseType')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('expenses.index', compact('expenses'));
    }

    // Show create form
    public function create()
    {
        $expenseTypes = ExpenseType::all();
        return view('expenses.create', compact('expenseTypes'));
    }

    // Store expense
      public function store(Request $request)
    {
        $request->validate([
            'expense_type_id' => 'required|exists:expense_types,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
        ]);

        Expense::create([
            'user_id' => Auth::id(),
            'expense_type_id' => $request->expense_type_id,
            'amount' => $request->amount,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        // Redirect to index page with success message
        return redirect()->route('expenses.index')->with('success', 'Expense submitted successfully!');
    }

    // Admin view of all expenses
    public function adminIndex()
    {
        $expenses = Expense::with(['user', 'expenseType'])
            ->latest()
            ->get();

        return view('admin.expenses.index', compact('expenses'));
    }
}
