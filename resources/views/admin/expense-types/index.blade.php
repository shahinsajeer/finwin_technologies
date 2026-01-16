@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- White background container --}}
    <div class="bg-white p-6 rounded shadow">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Expense Type List</h1>

            {{-- Add Expense Type Button (White bg, Pink text) --}}
            <a href="{{ route('admin.expense-types.create') }}"
               class="bg-white border border-pink-600 text-pink-600 px-4 py-2 rounded font-medium
                      hover:bg-pink-50 hover:text-pink-700 transition-colors duration-200">
                Add Expense Type
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">Name</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($expenseTypes as $type)
                <tr>
                    <td class="border p-2">{{ $type->name }}</td>

                    <td class="border p-2">
                        {{ $type->status ? 'Active' : 'Inactive' }}
                    </td>

                    <td class="border p-2 flex gap-3">
                        {{-- Edit Icon --}}
                        <a href="{{ route('admin.expense-types.edit', $type->id) }}"
                           class="text-blue-600">
                            ✏️
                        </a>

                        {{-- Delete Icon --}}
                        <form method="POST"
                              action="{{ route('admin.expense-types.destroy', $type->id) }}"
                              onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">🗑️</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection
