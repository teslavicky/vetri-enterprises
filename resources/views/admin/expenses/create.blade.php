@extends('layouts.admin')

@section('content')
<div class="container py-4">

    <h2 class="mb-4">Add New Expense</h2>

    <form action="{{ route('admin.expenses.store') }}" method="POST">
        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Category *</label>
                <select name="category" class="form-control" required>
                    <option value="">Select Category</option>
                    <option value="Electricity">Electricity</option>
                    <option value="Rent">Rent</option>
                    <option value="Salary">Salary</option>
                    <option value="Transport">Transport</option>
                    <option value="Maintenance">Maintenance</option>
                    <option value="Internet">Internet</option>
                    <option value="Office Supplies">Office Supplies</option>
                    <option value="Other">Other</option>
                </select>
                @error('category') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Expense Title *</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title') }}" required>
                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Amount (₹) *</label>
                <input type="number" name="amount" class="form-control"
                       step="0.01" min="0.01" value="{{ old('amount') }}" required>
                @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Expense Date *</label>
                <input type="date" name="expense_date" class="form-control"
                       value="{{ old('expense_date', date('Y-m-d')) }}" required>
                @error('expense_date') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-control">
                    <option value="">Select Payment</option>
                    <option value="Cash">Cash</option>
                    <option value="UPI">UPI</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Card">Card</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Reference Number</label>
                <input type="text" name="reference_number"
                       class="form-control" value="{{ old('reference_number') }}">
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
            </div>

        </div>

        <button type="submit" class="btn btn-primary">Save Expense</button>

        <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>
</div>
@endsection
