<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvoiceDocument;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InvoiceDocumentController extends Controller
{
    public function index()
    {
        $documents = InvoiceDocument::with('customer')
            ->latest()
            ->paginate(15);

        return view('admin.invoice-documents.index', compact('documents'));
    }

    public function create()
    {
        $customers = User::where('role', 'customer')
            ->orderBy('name')
            ->get();

        return view('admin.invoice-documents.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'invoice_number' => ['required', 'string', 'max:255', 'unique:invoice_documents,invoice_number'],
            'document_type' => [
                'required',
                Rule::in(['sales_invoice', 'estimate', 'gst_bill']),
            ],
            'title' => ['nullable', 'string', 'max:255'],
            'document_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'document_file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $path = $request->file('document_file')
            ->store('invoice-documents', 'public');

        InvoiceDocument::create([
            'user_id' => $validated['user_id'],
            'invoice_number' => $validated['invoice_number'],
            'document_type' => $validated['document_type'],
            'title' => $validated['title'] ?? null,
            'document_date' => $validated['document_date'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'file_path' => $path,
            'uploaded_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.invoice-documents.index')
            ->with('success', 'Invoice document uploaded successfully.');
    }

    public function destroy(InvoiceDocument $invoiceDocument)
    {
        Storage::disk('public')->delete($invoiceDocument->file_path);

        $invoiceDocument->delete();

        return back()->with('success', 'Invoice document deleted successfully.');
    }
}