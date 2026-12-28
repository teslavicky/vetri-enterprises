
@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Expense</h2>
        <p class="text-gray-500 mt-1">Update your business expense details</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

        <form action="{{ route('admin.expenses.update', $expense) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Category *</label>
                    <select name="category" required class="w-full border border-gray-300 rounded-lg px-4 py-3">
                        @foreach(['Electricity', 'Rent', 'Salary', 'Transport', 'Maintenance', 'Internet', 'Office Supplies', 'Other'] as $category)
                            <option value="{{ $category }}" {{ old('category', $expense->category) == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    @error('category') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Expense Title *</label>
                    <input type="text" name="title" value="{{ old('title', $expense->title) }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-3">
                    @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Amount (₹) *</label>
                    <input type="number" name="amount" step="0.01" min="0.01"
                           value="{{ old('amount', $expense->amount) }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-3">
                    @error('amount') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Expense Date *</label>
                    <input type="date" name="expense_date"
                           value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}"
                           required class="w-full border border-gray-300 rounded-lg px-4 py-3">
                    @error('expense_date') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Payment Method</label>
                    <select name="payment_method" class="w-full border border-gray-300 rounded-lg px-4 py-3">
                        <option value="">Select Payment</option>
                        @foreach(['Cash', 'UPI', 'Bank Transfer', 'Card', 'Other'] as $method)
                            <option value="{{ $method }}" {{ old('payment_method', $expense->payment_method) == $method ? 'selected' : '' }}>
                                {{ $method }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Reference Number</label>
                    <input type="text" name="reference_number"
                           value="{{ old('reference_number', $expense->reference_number) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>
                    <textarea name="notes" rows="4"
                              class="w-full border border-gray-300 rounded-lg px-4 py-3">{{ old('notes', $expense->notes) }}</textarea>
                </div>

            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-3 mt-7 pt-5 border-t border-gray-200">

                <button type="submit"
                        style="background:#16a34a;color:white;padding:13px 25px;border:0;border-radius:8px;font-weight:700;cursor:pointer;box-shadow:0 4px 10px rgba(22,163,74,.25);">
                    ✓ UPDATE EXPENSE
                </button>

                <a href="{{ route('admin.expenses.index') }}"
                   style="background:#6b7280;color:white;padding:13px 25px;border-radius:8px;font-weight:700;text-decoration:none;display:inline-block;">
                    CANCEL
                </a>

            </div>

        </form>
    </div>
</div>
@endsection
