@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-bold mb-6">Edit Expense Type</h1>

    <form method="POST"
          action="{{ route('admin.expense-types.update', $expenseType->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Expense Name</label>
            <input type="text" name="name"
                   value="{{ $expenseType->name }}"
                   class="border p-2 w-full rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Status</label>
            <select name="status" class="border p-2 w-full rounded">
                <option value="1" {{ $expenseType->status ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$expenseType->status ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button type="submit"
        style="background-color: #2563eb; color: white;"
        class="px-4 py-2 rounded font-semibold hover:bg-blue-700">
    Submit
</button>

        <a href="{{ route('admin.expense-types.index') }}"
           class="bg-red-500 text-white px-4 py-2 rounded ml-2">
            Cancel
        </a>
    </form>
</div>
@endsection
