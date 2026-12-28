
@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Expense Management</h2>
            <p class="text-gray-500 mt-1">Manage your business expenses</p>
        </div>

        <a href="{{ route('admin.expenses.create') }}"
           style="background:#16a34a;color:white;padding:14px 24px;border-radius:9px;font-weight:700;display:inline-block;box-shadow:0 4px 10px rgba(22,163,74,.3);text-decoration:none;">
            + ADD NEW EXPENSE
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <p class="text-gray-500 font-medium">Total Expenses</p>
        <h3 class="text-3xl font-bold text-red-600 mt-2">
            ₹{{ number_format((float) $totalExpenses, 2) }}
        </h3>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-800">Expense List</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">Expense No.</th>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Category</th>
                        <th class="px-5 py-4">Title</th>
                        <th class="px-5 py-4">Amount</th>
                        <th class="px-5 py-4">Payment</th>
                        <th class="px-5 py-4 text-center">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse($expenses as $expense)
                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4 font-medium text-gray-700">
                                {{ $expense->expense_number }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $expense->expense_date->format('d-m-Y') }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $expense->category }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $expense->title }}
                            </td>

                            <td class="px-5 py-4 font-bold text-red-600">
                                ₹{{ number_format((float) $expense->amount, 2) }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $expense->payment_method ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <div style="display:flex;justify-content:center;align-items:center;gap:8px;">

                                    <a href="{{ route('admin.expenses.edit', $expense) }}"
                                       style="background:#2563eb;color:white;padding:9px 16px;border-radius:6px;font-weight:600;text-decoration:none;display:inline-block;">
                                        EDIT
                                    </a>

                                    <form action="{{ route('admin.expenses.destroy', $expense) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this expense?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                style="background:#dc2626;color:white;padding:9px 16px;border:0;border-radius:6px;font-weight:600;cursor:pointer;">
                                            DELETE
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-gray-500">
                                No expenses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="px-5 py-4 border-t border-gray-200">
            {{ $expenses->links() }}
        </div>

    </div>
</div>
@endsection
