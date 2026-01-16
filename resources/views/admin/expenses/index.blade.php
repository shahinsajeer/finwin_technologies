@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">

    <div class="bg-white rounded-lg shadow-md p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">
                Admin – Expense Requests
            </h1>

            <a href="{{ route('admin.expense-types.index') }}"
               class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded font-medium">
                Manage Expense Types
            </a>
        </div>

        {{-- Success message --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2 text-left">Employee</th>
                        <th class="border px-4 py-2 text-left">Type</th>
                        <th class="border px-4 py-2 text-left">Amount</th>
                        <th class="border px-4 py-2 text-left">Description</th>
                        <th class="border px-4 py-2 text-left">Status</th>
                        <th class="border px-4 py-2 text-left">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($expenses as $expense)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-4 py-2">
                                {{ $expense->user?->name ?? 'N/A' }}
                            </td>

                            <td class="border px-4 py-2">
                                {{ $expense->expenseType?->name ?? 'N/A' }}
                            </td>

                            <td class="border px-4 py-2 font-semibold">
                                ₹ {{ $expense->amount }}
                            </td>

                            <td class="border px-4 py-2">
                                {{ $expense->description ?? '-' }}
                            </td>

                            {{-- STATUS TEXT COLORS ONLY --}}
                            <td class="border px-4 py-2 font-semibold capitalize">
                                @if($expense->status === 'approved')
                                    <span class="text-green-600">
                                        Approved
                                    </span>
                                @elseif($expense->status === 'rejected')
                                    <span class="text-red-600">
                                        Rejected
                                    </span>
                                @else
                                    <span class="text-gray-500">
                                        Pending
                                    </span>
                                @endif
                            </td>

                            {{-- ACTION BUTTONS --}}
                            <td class="border px-4 py-2">
                                @if($expense->status === 'pending')
                                    <div x-data="{ open: false }" class="flex gap-2">

                                        {{-- Approve --}}
  <form method="POST" action="{{ route('admin.expenses.approve', $expense) }}">
    @csrf
    <button type="submit"
        class="border border-green-600 text-green-600 hover:bg-green-50 hover:text-green-700 px-3 py-1 rounded font-medium">
        Approve
    </button>
</form>



                                        {{-- Reject --}}
                                       <button @click="open = true"
    class="border border-red-600 text-red-600 hover:bg-red-50 hover:text-red-700 px-3 py-1 rounded font-medium">
    Reject
</button>


                                        {{-- Reject Modal --}}
                                        <div x-show="open" x-transition
                                             class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                                            <div class="bg-white rounded-lg shadow-lg p-6 w-96">
                                                <h2 class="text-lg font-bold mb-4">Reject Expense</h2>

                                                <form method="POST" action="{{ route('admin.expenses.reject', $expense) }}">
                                                    @csrf
                                                    <input type="text" name="admin_reason"
                                                           placeholder="Enter reject reason" required
                                                           class="border w-full px-3 py-2 rounded mb-4">

                                                    <div class="flex justify-end gap-2">
                                                        <button type="button" @click="open = false"
                                                                class="px-4 py-2 rounded border hover:bg-gray-100">
                                                            Cancel
                                                        </button>

                                                        <button type="submit"
                                                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-medium">
                                                            Reject
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                    </div>
                                @else
                                    <span class="text-gray-400">No action</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-gray-500 py-6">
                                No expense requests found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<script src="//unpkg.com/alpinejs" defer></script>
@endsection
