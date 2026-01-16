<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Show all expenses for admin
    public function index(Request $request)
    {
        $status = $request->status;

        $expenses = Expense::with(['user', 'expenseType'])
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->get();

        return view('admin.expenses.index', compact('expenses', 'status'));
    }

    // Approve expense
    public function approve(Expense $expense)
    {
        $expense->update(['status' => 'approved']);
        return back()->with('success', 'Expense approved.');
    }

    // Reject expense
    public function reject(Request $request, Expense $expense)
    {
        $request->validate([
            'admin_reason' => 'required|string|max:255',
        ]);

        $expense->update([
            'status' => 'rejected',
            'admin_reason' => $request->admin_reason,
        ]);

        return back()->with('success', 'Expense rejected with reason.');
    }
}
