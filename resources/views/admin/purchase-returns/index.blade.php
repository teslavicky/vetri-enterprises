
@extends('layouts.admin')

@section('content')
<div class="container" style="max-width:1200px;margin:auto;padding:20px;">

    <h2 style="font-size:26px;color:#222;margin-bottom:20px;">
        Purchase Return History
    </h2>

    <a href="{{ route('admin.purchase-returns.create') }}"
       style="display:inline-block;padding:12px 20px;background:#198754;color:white;text-decoration:none;border-radius:6px;font-weight:bold;margin-bottom:15px;">
        + New Purchase Return
    </a>

    @if(session('success'))
        <div style="background:#d1e7dd;color:#0f5132;padding:12px;border-radius:6px;margin:15px 0;">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;background:white;">
            <thead>
                <tr style="background:#333;color:white;">
                    <th style="padding:14px;">Return No.</th>
                    <th style="padding:14px;">Supplier</th>
                    <th style="padding:14px;">Return Date</th>
                    <th style="padding:14px;">Total Amount</th>
                    <th style="padding:14px;">Status</th>
                    <th style="padding:14px;">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($returns as $return)
                    <tr style="border-bottom:1px solid #ddd;text-align:center;">
                        <td style="padding:14px;">
                            {{ $return->return_number }}
                        </td>

                        <td style="padding:14px;">
                            {{ $return->supplier->name ?? '-' }}
                        </td>

                        <td style="padding:14px;">
                            {{ $return->return_date->format('d-m-Y') }}
                        </td>

                        <td style="padding:14px;font-weight:bold;">
                            ₹{{ number_format($return->grand_total, 2) }}
                        </td>

                        <td style="padding:14px;">
                            <span style="background:#d1e7dd;color:#0f5132;padding:6px 12px;border-radius:20px;font-size:12px;font-weight:bold;">
                                {{ ucfirst($return->status) }}
                            </span>
                        </td>

                        <td style="padding:14px;">
                            <a href="{{ route('admin.purchase-returns.show', $return->id) }}"
                               style="display:inline-block;background:#f07818;color:white;padding:9px 20px;text-decoration:none;border-radius:5px;font-weight:bold;box-shadow:0 2px 5px rgba(0,0,0,0.15);">
                                👁 View Invoice
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:25px;text-align:center;color:#777;">
                            No purchase returns found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $returns->links() }}
    </div>

</div>
@endsection
