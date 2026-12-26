
<x-app-layout>
    <div style="background:#f3f4f6; min-height:100vh; padding:30px 15px;">
        <div style="max-width:1200px; margin:auto;">
            <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 3px 12px rgba(0,0,0,0.08);">

                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:20px;">
                    <div>
                        <h2 style="font-size:26px; font-weight:bold; color:#1f2937;">
                            Customer Management
                        </h2>
                        <p style="color:#6b7280; margin-top:5px;">
                            Manage customers, GST verification and wholesale accounts.
                        </p>
                    </div>

                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        <a href="{{ route('admin.dashboard') }}"
                           style="background:#f07818; color:white; padding:11px 18px; border-radius:6px; text-decoration:none; font-weight:bold;">
                            Dashboard
                        </a>

                        <a href="{{ route('admin.customers.create') }}"
                           style="background:#2563eb; color:white; padding:11px 18px; border-radius:6px; text-decoration:none; font-weight:bold;">
                            + Add New Customer
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div style="background:#dcfce7; color:#166534; border:1px solid #16a34a; padding:15px; border-radius:8px; margin-bottom:20px; font-weight:bold;">
                        ✓ {{ session('success') }}
                    </div>
                @endif

                <div style="background:#eff6ff; padding:15px; border-radius:8px; margin-bottom:20px;">
                    <strong>Total Customers:</strong>
                    {{ $customers->total() }}
                </div>

                <div style="overflow-x:auto;">
                    <table style="width:100%; border-collapse:collapse; min-width:950px;">
                        <thead>
                            <tr style="background:#1e40af; color:white; text-align:left;">
                                <th style="padding:13px;">Customer</th>
                                <th style="padding:13px;">Contact</th>
                                <th style="padding:13px;">GSTIN</th>
                                <th style="padding:13px;">GST Status</th>
                                <th style="padding:13px;">Wholesale Status</th>
                                <th style="padding:13px;">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($customers as $customer)
                                <tr style="border-bottom:1px solid #e5e7eb;">
                                    <td style="padding:13px;">
                                        <strong>{{ $customer->name }}</strong>
                                        <br>
                                        <small style="color:#6b7280;">
                                            ID: {{ $customer->id }}
                                        </small>
                                    </td>

                                    <td style="padding:13px;">
                                        {{ $customer->email }}
                                        <br>
                                        {{ $customer->mobile ?? 'No mobile' }}
                                    </td>

                                    <td style="padding:13px; font-weight:bold;">
                                        {{ $customer->gstin ?? 'Not submitted' }}
                                    </td>

                                    <td style="padding:13px;">
                                        @php
                                            $gstStatus = $customer->gst_status ?? 'not_submitted';
                                        @endphp

                                        <span style="
                                            padding:6px 10px;
                                            border-radius:20px;
                                            font-size:12px;
                                            font-weight:bold;
                                            background:{{ $gstStatus === 'approved' ? '#dcfce7' : ($gstStatus === 'rejected' ? '#fee2e2' : '#fef3c7') }};
                                            color:{{ $gstStatus === 'approved' ? '#166534' : ($gstStatus === 'rejected' ? '#991b1b' : '#92400e') }};
                                        ">
                                            {{ ucfirst(str_replace('_', ' ', $gstStatus)) }}
                                        </span>
                                    </td>

                                    <td style="padding:13px;">
                                        {{ ucfirst($customer->wholesale_status ?? 'retail') }}
                                    </td>

                                    <td style="padding:13px;">

                                        @if($gstStatus !== 'not_submitted' && $gstStatus !== 'approved')
                                            <form method="POST"
                                                action="{{ route('admin.customers.approve', $customer->id) }}"
                                                style="margin-bottom:8px;">
                                                @csrf
                                                <button type="submit"
                                                    onclick="return confirm('Approve this customer GST and wholesale account?')"
                                                    style="background:#16a34a; color:white; padding:8px 13px; border:0; border-radius:5px; cursor:pointer;">
                                                    APPROVE
                                                </button>
                                            </form>
                                        @endif

                                        @if($gstStatus !== 'not_submitted' && $gstStatus !== 'rejected')
                                            <form method="POST"
                                                action="{{ route('admin.customers.reject', $customer->id) }}"
                                                style="margin-bottom:8px;">
                                                @csrf
                                                <button type="submit"
                                                    onclick="return confirm('Reject this customer GST and wholesale account?')"
                                                    style="background:#dc2626; color:white; padding:8px 13px; border:0; border-radius:5px; cursor:pointer;">
                                                    REJECT
                                                </button>
                                            </form>
                                        @endif

                                        @if($gstStatus === 'not_submitted')
                                            <span style="color:#9ca3af; font-size:12px; display:block; margin-bottom:8px;">
                                                Waiting for GSTIN
                                            </span>
                                        @endif

                                        <form method="POST"
                                            action="{{ route('admin.customers.destroy', $customer->id) }}"
                                            onsubmit="return confirm('Are you sure you want to permanently delete this customer?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                style="background:#991b1b; color:white; padding:8px 13px; border:0; border-radius:5px; cursor:pointer;">
                                                DELETE
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding:30px; text-align:center; color:#6b7280;">
                                        No customers found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="margin-top:25px;">
                    {{ $customers->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
