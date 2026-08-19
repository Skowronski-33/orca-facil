<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['client', 'quote'])->orderBy('id', 'desc')->get();
        return view('invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'quote.items.product', 'quote.user']);
        return view('invoices.show', compact('invoice'));
    }

    public function generatePDF(Invoice $invoice)
    {
        $invoice->load(['client', 'quote.items.product', 'quote.user']);
        $company = auth()->user()->company;
        $pdf = Pdf::loadView('pdfs.invoice', compact('invoice', 'company'));
        return $pdf->stream("nota_{$invoice->invoice_number}.pdf");
    }
}
