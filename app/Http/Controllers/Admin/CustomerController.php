<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = User::where('role', 'customer')
            ->latest()
            ->paginate(15);

        return view('admin.customers.index', compact('customers'));
    }

    // Show Add Customer Form
    public function create(): View
    {
        return view('admin.customers.create');
    }

    // Save New Customer
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'mobile' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:10'],
            'gstin' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            ...$validated,
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'gst_status' => 'pending',
            'wholesale_status' => 'pending',
        ]);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer added successfully!');
    }

    // Approve Customer
    public function approve(User $customer): RedirectResponse
    {
        abort_unless($customer->role === 'customer', 404);

        $customer->gst_status = 'approved';
        $customer->wholesale_status = 'approved';
        $customer->save();

        return back()->with('success', 'Customer GST and wholesale account approved successfully!');
    }

    // Reject Customer
    public function reject(Request $request, User $customer): RedirectResponse
    {
        abort_unless($customer->role === 'customer', 404);

        $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $customer->gst_status = 'rejected';
        $customer->wholesale_status = 'rejected';
        $customer->save();

        return back()->with('success', 'Customer GST and wholesale account rejected.');
    }

    // Delete Customer
    public function destroy(User $customer): RedirectResponse
    {
        abort_unless($customer->role === 'customer', 404);

        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer deleted successfully!');
    }
}
