<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExpenseType;
use Illuminate\Http\Request;

class ExpenseTypeController extends Controller
{
    public function index()
    {
        $expenseTypes = ExpenseType::latest()->get();
        return view('admin.expense-types.index', compact('expenseTypes'));
    }

    public function create()
    {
        return view('admin.expense-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required'
        ]);

        ExpenseType::create([
            'name' => $request->name,
            'status' => $request->status
        ]);

        return redirect()
            ->route('admin.expense-types.index')
            ->with('success', 'Expense Type created successfully');
    }

    public function edit(ExpenseType $expenseType)
    {
        return view('admin.expense-types.edit', compact('expenseType'));
    }

    public function update(Request $request, ExpenseType $expenseType)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required'
        ]);

        $expenseType->update([
            'name' => $request->name,
            'status' => $request->status
        ]);

        return redirect()
            ->route('admin.expense-types.index')
            ->with('success', 'Expense Type updated successfully');
    }

    public function destroy(ExpenseType $expenseType)
    {
        $expenseType->delete();

        return redirect()
            ->route('admin.expense-types.index')
            ->with('success', 'Expense Type deleted successfully');
    }
}
