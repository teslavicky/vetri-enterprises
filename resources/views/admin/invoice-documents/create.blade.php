
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Upload Invoice Document
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-xl p-6">

                @if($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded mb-5">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.invoice-documents.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="mb-5">
                        <label class="block font-bold mb-2">Select Customer *</label>
                        <select name="user_id" required class="w-full border rounded-lg p-3">
                            <option value="">-- Select Customer --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">
                                    {{ $customer->name }} ({{ $customer->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-5">
                        <label class="block font-bold mb-2">Invoice Number *</label>
                        <input type="text" name="invoice_number" required
                               placeholder="VE-INV-001"
                               class="w-full border rounded-lg p-3">
                    </div>

                    <div class="mb-5">
                        <label class="block font-bold mb-2">Document Type *</label>
                        <select name="document_type" required class="w-full border rounded-lg p-3">
                            <option value="">-- Select Type --</option>
                            <option value="sales_invoice">Sales Invoice</option>
                            <option value="estimate">Estimate</option>
                            <option value="gst_bill">GST Bill</option>
                        </select>
                    </div>

                    <div class="mb-5">
                        <label class="block font-bold mb-2">Document Date</label>
                        <input type="date" name="document_date"
                               class="w-full border rounded-lg p-3">
                    </div>

                    <div class="mb-5">
                        <label class="block font-bold mb-2">Document Title</label>
                        <input type="text" name="title"
                               placeholder="Optional title"
                               class="w-full border rounded-lg p-3">
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold mb-2">Choose PDF File *</label>
                        <input type="file"
                               name="document_file"
                               accept=".pdf,application/pdf"
                               required
                               class="w-full border rounded-lg p-3 bg-gray-50">
                        <p class="text-sm text-gray-500 mt-2">
                            PDF only – Maximum 10 MB.
                        </p>
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold mb-2">Notes</label>
                        <textarea name="notes" rows="3"
                                  class="w-full border rounded-lg p-3"></textarea>
                    </div>

                    <div class="flex flex-wrap gap-3">

                        <button type="submit"
                                style="background:#f97316;color:white;padding:13px 28px;border-radius:8px;font-weight:bold;">
                            Upload & Save Document
                        </button>

                        <a href="{{ route('admin.invoice-documents.index') }}"
                           style="background:#6b7280;color:white;padding:13px 28px;border-radius:8px;text-decoration:none;font-weight:bold;">
                            Cancel
                        </a>

                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
