<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\Product;
use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\SequentialNumberGenerator;

class QuoteController extends Controller
{
    public function index()
    {
        // Atendente can see all quotes, but they will have restricted buttons in blade.
        // Let's load clients and users to avoid N+1 queries.
        $quotes = Quote::with(['client', 'user'])->orderBy('id', 'desc')->get();
        return view('quotes.index', compact('quotes'));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        return view('quotes.create', compact('clients', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'validity_date' => ['required', 'date', 'after_or_equal:today'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'status' => ['required', 'in:rascunho,pendente,aprovado,cancelado'],
            'observations' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        // Atendente can only create as 'rascunho' or 'pendente'
        if (auth()->user()->isAtendente() && in_array($request->status, ['aprovado', 'cancelado'])) {
            return redirect()->back()->withInput()->with('error', 'Como atendente, você só pode criar orçamentos com status rascunho ou pendente.');
        }

        try {
            DB::beginTransaction();

            // 1. Generate Quote Number (ORC-YEAR-SEQUENCE)
            $year = now()->year;
            $lastQuote = Quote::where('quote_number', 'like', "ORC-{$year}-%")
                ->orderBy('id', 'desc')
                ->first();
            $quoteNumber = SequentialNumberGenerator::generate('ORC', $year, $lastQuote?->quote_number);

            // 2. Create the Quote instance first with temporary total_amount = 0
            $quote = Quote::create([
                'quote_number' => $quoteNumber,
                'client_id' => $request->client_id,
                'user_id' => auth()->id(),
                'total_amount' => 0.00,
                'discount' => $request->discount ?? 0.00,
                'tax' => $request->tax ?? 0.00,
                'status' => $request->status,
                'validity_date' => $request->validity_date,
                'observations' => $request->observations,
            ]);

            // 3. Process items and lock prices
            $subtotal = 0;
            foreach ($request->items as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $unitPrice = $product->price; // Price freeze copy
                $totalPrice = $unitPrice * $itemData['quantity'];
                $subtotal += $totalPrice;

                QuoteItem::create([
                    'quote_id' => $quote->id,
                    'product_id' => $product->id,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);
            }

            // 4. Calculate total amount with tax and discount (discount first, then tax)
            $subtotalWithDiscount = max(0, $subtotal - ($request->discount ?? 0.00));
            $taxAmount = $subtotalWithDiscount * (($request->tax ?? 0.00) / 100);
            $totalAmount = $subtotalWithDiscount + $taxAmount;

            $quote->update(['total_amount' => $totalAmount]);

            // 5. If status is approved, convert to invoice automatically
            if ($quote->status === 'aprovado') {
                if (auth()->user()->isAtendente()) {
                    DB::rollBack();
                    return redirect()->back()->withInput()->with('error', 'Você não tem permissão para aprovar ou converter orçamentos em Notas.');
                }
                $this->createInvoiceForQuote($quote);
            }

            DB::commit();

            return redirect()->route('quotes.index')->with('success', 'Orçamento cadastrado com sucesso.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Erro ao salvar orçamento: ' . $e->getMessage());
        }
    }

    public function show(Quote $quote)
    {
        $quote->load(['client', 'user', 'items.product', 'invoice']);
        return view('quotes.show', compact('quote'));
    }

    public function edit(Quote $quote)
    {
        // If status is aprovado or cancelado, block edit
        if (in_array($quote->status, ['aprovado', 'cancelado'])) {
            return redirect()->route('quotes.index')->with('error', 'Orçamento não pode ser editado (status: ' . $quote->status . ').');
        }

        // Atendente can only edit their own quotes
        if (auth()->user()->isAtendente() && $quote->user_id !== auth()->id()) {
            return redirect()->route('quotes.index')->with('error', 'Você só pode editar os seus próprios orçamentos.');
        }

        $clients = Client::orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        $quote->load('items');

        return view('quotes.edit', compact('quote', 'clients', 'products'));
    }

    public function update(Request $request, Quote $quote)
    {
        // If status is aprovado or cancelado, block update
        if (in_array($quote->status, ['aprovado', 'cancelado'])) {
            return redirect()->route('quotes.index')->with('error', 'Orçamento não pode ser editado (status: ' . $quote->status . ').');
        }

        // Atendente can only edit their own quotes
        if (auth()->user()->isAtendente() && $quote->user_id !== auth()->id()) {
            return redirect()->route('quotes.index')->with('error', 'Você só pode editar os seus próprios orçamentos.');
        }

        $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'validity_date' => ['required', 'date', 'after_or_equal:today'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'status' => ['required', 'in:rascunho,pendente,aprovado,cancelado'],
            'observations' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        // Atendente cannot set to approved or cancelled
        if (auth()->user()->isAtendente() && in_array($request->status, ['aprovado', 'cancelado'])) {
            return redirect()->back()->withInput()->with('error', 'Como atendente, você não pode aprovar ou cancelar orçamentos.');
        }

        try {
            DB::beginTransaction();

            // Delete old items
            $quote->items()->delete();

            // Re-process items and calculate subtotal
            $subtotal = 0;
            foreach ($request->items as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $unitPrice = $product->price; // Price freeze copy
                $totalPrice = $unitPrice * $itemData['quantity'];
                $subtotal += $totalPrice;

                QuoteItem::create([
                    'quote_id' => $quote->id,
                    'product_id' => $product->id,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);
            }

            // Calculate total amount with tax and discount (discount first, then tax)
            $subtotalWithDiscount = max(0, $subtotal - ($request->discount ?? 0.00));
            $taxAmount = $subtotalWithDiscount * (($request->tax ?? 0.00) / 100);
            $totalAmount = $subtotalWithDiscount + $taxAmount;

            $quote->update([
                'client_id' => $request->client_id,
                'total_amount' => $totalAmount,
                'discount' => $request->discount ?? 0.00,
                'tax' => $request->tax ?? 0.00,
                'status' => $request->status,
                'validity_date' => $request->validity_date,
                'observations' => $request->observations,
            ]);

            // If status is approved, convert to invoice automatically
            if ($quote->status === 'aprovado') {
                if (auth()->user()->isAtendente()) {
                    DB::rollBack();
                    return redirect()->back()->withInput()->with('error', 'Você não tem permissão para aprovar ou converter orçamentos em Notas.');
                }
                $this->createInvoiceForQuote($quote);
            }

            DB::commit();

            return redirect()->route('quotes.index')->with('success', 'Orçamento atualizado com sucesso.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Erro ao salvar orçamento: ' . $e->getMessage());
        }
    }

    public function destroy(Quote $quote)
    {
        // Atendente can only delete their own quotes
        if (auth()->user()->isAtendente() && $quote->user_id !== auth()->id()) {
            return redirect()->route('quotes.index')->with('error', 'Você só pode excluir os seus próprios orçamentos.');
        }

        // Cannot delete approved quote
        if ($quote->status === 'aprovado') {
            return redirect()->route('quotes.index')->with('error', 'Orçamentos aprovados não podem ser excluídos.');
        }

        $quote->delete();

        return redirect()->route('quotes.index')->with('success', 'Orçamento excluído com sucesso.');
    }

    public function convertToInvoice(Quote $quote)
    {
        // Check ACL (Atendente blocked)
        if (auth()->user()->isAtendente()) {
            return redirect()->route('quotes.index')->with('error', 'Apenas Administradores e Gerentes podem converter orçamentos em Notas.');
        }

        // Check if already approved/converted
        if ($quote->status === 'aprovado') {
            return redirect()->route('quotes.index')->with('error', 'Este orçamento já foi aprovado e convertido.');
        }

        try {
            DB::beginTransaction();

            $quote->update(['status' => 'aprovado']);
            $this->createInvoiceForQuote($quote);

            DB::commit();

            return redirect()->route('invoices.index')->with('success', 'Orçamento convertido em Nota com sucesso.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('quotes.index')->with('error', 'Erro ao converter orçamento: ' . $e->getMessage());
        }
    }

    public function generatePDF(Quote $quote)
    {
        $quote->load(['client', 'user', 'items.product']);
        $company = auth()->user()->company;
        $pdf = Pdf::loadView('pdfs.quote', compact('quote', 'company'));
        return $pdf->stream("orcamento_{$quote->quote_number}.pdf");
    }

    /**
     * Helper to create invoice for an approved quote.
     */
    private function createInvoiceForQuote(Quote $quote)
    {
        // Generate Invoice Number (NOT-YEAR-SEQUENCE)
        $year = now()->year;
        $lastInvoice = Invoice::where('invoice_number', 'like', "NOT-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();
        $invoiceNumber = SequentialNumberGenerator::generate('NOT', $year, $lastInvoice?->invoice_number);

        return Invoice::create([
            'invoice_number' => $invoiceNumber,
            'quote_id' => $quote->id,
            'client_id' => $quote->client_id,
            'total_amount' => $quote->total_amount,
            'issued_date' => now()->toDateString(),
        ]);
    }
}
