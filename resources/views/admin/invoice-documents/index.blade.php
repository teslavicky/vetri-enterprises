
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Invoice Documents
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">
                        Customer Documents
                    </h3>
                    <p class="text-gray-500 mt-1">
                        Sales Invoice, Estimate and GST Bill
                    </p>
                </div>

                <a href="{{ route('admin.invoice-documents.create') }}"
                   style="display:inline-flex; align-items:center; gap:8px; background:#f97316; color:#ffffff; padding:13px 24px; border-radius:8px; font-weight:700; font-size:15px; text-decoration:none; box-shadow:0 3px 8px rgba(0,0,0,0.15);">
                    <span style="font-size:20px;">+</span>
                    Upload Document
                </a>
            </div>

            <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-gray-200">

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-5 py-4 text-left text-sm font-bold text-gray-700">
                                    Invoice Number
                                </th>

                                <th class="px-5 py-4 text-left text-sm font-bold text-gray-700">
                                    Customer
                                </th>

                                <th class="px-5 py-4 text-left text-sm font-bold text-gray-700">
                                    Document Type
                                </th>

                                <th class="px-5 py-4 text-left text-sm font-bold text-gray-700">
                                    Date
                                </th>

                                <th class="px-5 py-4 text-left text-sm font-bold text-gray-700">
                                    PDF
                                </th>

                                <th class="px-5 py-4 text-left text-sm font-bold text-gray-700">
                                    Action
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse($documents as $document)
                                <tr class="hover:bg-gray-50">

                                    <td class="px-5 py-4 font-semibold text-gray-800">
                                        {{ $document->invoice_number }}
                                    </td>

                                    <td class="px-5 py-4 text-gray-700">
                                        {{ $document->customer?->name ?? 'Unavailable' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        @switch($document->document_type)
                                            @case('sales_invoice')
                                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                    Sales Invoice
                                                </span>
                                                @break

                                            @case('estimate')
                                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                    Estimate
                                                </span>
                                                @break

                                            @case('gst_bill')
                                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                    GST Bill
                                                </span>
                                                @break
                                        @endswitch
                                    </td>

                                    <td class="px-5 py-4 text-gray-700">
                                        {{ $document->document_date?->format('d-m-Y') ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <a href="{{ asset('storage/'.$document->file_path) }}"
                                           target="_blank"
                                           style="color:#2563eb; font-weight:600; text-decoration:underline;">
                                            View PDF
                                        </a>
                                    </td>

                                    <td class="px-5 py-4">
                                        <form method="POST"
                                              action="{{ route('admin.invoice-documents.destroy', $document) }}"
                                              onsubmit="return confirm('Are you sure you want to delete this document?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    style="background:#dc2626; color:white; padding:7px 14px; border-radius:6px; font-weight:600;">
                                                Delete
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-12 text-center">
                                        <div class="text-gray-500 text-lg font-semibold">
                                            No invoice documents uploaded yet.
                                        </div>
                                        <p class="text-gray-400 text-sm mt-2">
                                            Click Upload Document to add your first PDF.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-5">
                {{ $documents->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
