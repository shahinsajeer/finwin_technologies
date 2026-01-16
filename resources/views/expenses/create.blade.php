@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-bold mb-6">Add Expense</h1>

    @if(session('success'))
        <div id="success-msg" class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('expenses.store') }}">
        @csrf

        {{-- Expense Type --}}
        <div class="mb-4">
            <label for="expense_type_id" class="font-semibold mb-1 block">Expense Type</label>
            <select name="expense_type_id" id="expense_type_id" required class="border rounded w-full p-2">
                <option value="">Select Expense Type</option>
                @foreach($expenseTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Amount --}}
        <div class="mb-4">
            <label for="amount" class="font-semibold mb-1 block">Amount</label>
            <input type="number" name="amount" id="amount" required
                   placeholder="Enter amount"
                   class="border rounded w-full p-2">
        </div>

        {{-- Description --}}
        <div class="mb-4">
            <label for="description" class="font-semibold mb-1 block">Description</label>
            <textarea name="description" id="description" rows="3"
                      placeholder="Optional description"
                      class="border rounded w-full p-2"></textarea>
        </div>

        {{-- Submit --}}
        <div class="text-right">
              <button type="submit"
        style="background-color: #2563eb; color: white;"
        class="px-4 py-2 rounded font-semibold hover:bg-blue-700">
    Submit
</button>
        </div>
    </form>
</div>

<script>
    setTimeout(() => {
        const msg = document.getElementById('success-msg');
        if(msg) msg.style.display = 'none';
    }, 5000);
</script>
@endsection
