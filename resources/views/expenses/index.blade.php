@extends('layouts.app')

@section('content')
<div class="w-full px-6 py-6 bg-gray-50 min-h-screen">

    {{-- Card container --}}
    <div class="bg-white rounded-lg shadow-md p-6 w-full">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <h1 class="text-2xl font-bold">
                My Expenses
            </h1>

            <a href="{{ route('expenses.create') }}"
               class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded font-medium">
                + Add New Expense
            </a>
        </div>

        {{-- Success message --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2 text-left">Type</th>
                        <th class="border px-4 py-2 text-left">Amount</th>
                        <th class="border px-4 py-2 text-left">Description</th>
                        <th class="border px-4 py-2 text-left">Status</th>
                        <th class="border px-4 py-2 text-left">Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-4 py-2">{{ $expense->expenseType?->name ?? 'N/A' }}</td>
                            <td class="border px-4 py-2 font-semibold">₹ {{ $expense->amount }}</td>
                            <td class="border px-4 py-2">{{ $expense->description ?? '-' }}</td>

                            {{-- Status with modal --}}
                            <td class="border px-4 py-2 capitalize" x-data="{ open: false }">
                                @if($expense->status === 'approved')
                                    <span class="text-green-600 font-semibold">Approved</span>
                                @elseif($expense->status === 'rejected')
                                    {{-- Flex container for inline text + icon --}}
                                    <div class="flex items-center gap-2 w-max">
                                        <span class="text-red-600 font-semibold">Rejected</span>

                                        {{-- Eye icon --}}
                                        <span @click="open = true" class="cursor-pointer text-gray-600 hover:text-gray-800">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 3C5 3 1.73 7.11 1.73 7.11a1 1 0 000 1.78S5 13 10 13s8.27-3.11 8.27-3.11a1 1 0 000-1.78S15 3 10 3zM10 11a3 3 0 110-6 3 3 0 010 6z" />
                                                <path d="M10 8a2 2 0 100-4 2 2 0 000 4z" />
                                            </svg>
                                        </span>
                                    </div>

                                    {{-- Modal --}}
                                    <div x-show="open" x-transition
                                         class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                                        <div class="bg-white rounded-lg shadow-lg p-6 w-96 max-w-full mx-4">
                                            <h2 class="text-lg font-bold mb-2">Reject Reason</h2>
                                            <p class="text-gray-700">{{ $expense->admin_reason ?? 'No reason provided' }}</p>
                                            <div class="flex justify-end mt-4">
                                                <button @click="open=false"
                                                        class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
                                                    Close
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-gray-500 font-semibold">Pending</span>
                                @endif
                            </td>

                            <td class="border px-4 py-2">
                                {{ $expense->created_at->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-500 py-6">
                                No expenses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

{{-- Include Alpine.js for modal --}}
<script src="//unpkg.com/alpinejs" defer></script>
@endsection
