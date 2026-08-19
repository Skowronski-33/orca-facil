@extends('layouts.app')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('invoices.index') }}">Notas Fiscais</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $invoice->invoice_number }}</li>
@endsection

@section('content')
<div class="row g-4">
    <!-- Summary Header -->
    <div class="col-12">
        <div class="enterprise-card mb-0">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="text-muted small fw-semibold">Nota Fiscal Eletrônica</span>
                    <h3 class="m-0 fw-bold text-title"><i class="fa-solid fa-receipt text-success me-2"></i>{{ $invoice->invoice_number }}</h3>
                    <div class="small text-muted mt-1">
                        Emitida em {{ $invoice->issued_date->format('d/m/Y') }} referente ao orçamento 
                        <a href="{{ route('quotes.show', $invoice->quote) }}" class="fw-bold text-decoration-none">
                            <strong>{{ $invoice->quote->quote_number }}</strong>
                        </a>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" class="btn btn-secondary">
                        <i class="fa-solid fa-file-pdf me-1 text-danger"></i> Imprimir PDF (Nota)
                    </a>
                    
                    <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                        Voltar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Client Info Card -->
    <div class="col-md-4">
        <div class="enterprise-card h-100 mb-0">
            <div class="fw-bold text-title border-bottom pb-2 mb-3" style="font-size: 0.95rem; border-color: var(--border-light) !important;">
                <i class="fa-solid fa-address-card me-2 text-muted"></i>Dados do Destinatário
            </div>
            
            <div class="mb-3">
                <label class="text-muted small d-block">Razão Social / Nome</label>
                <span class="fw-bold text-title">{{ $invoice->client->name }}</span>
            </div>

            <div class="mb-3">
                <label class="text-muted small d-block">Documento (CPF/CNPJ)</label>
                <span class="text-title">{{ $invoice->client->document }}</span>
            </div>

            <div class="mb-3">
                <label class="text-muted small d-block">E-mail</label>
                <span class="text-title">{{ $invoice->client->email }}</span>
            </div>

            <div class="mb-3">
                <label class="text-muted small d-block">Telefone</label>
                <span class="text-title">{{ $invoice->client->phone }}</span>
            </div>

            <div class="border-top pt-3 mt-3" style="border-color: var(--border-light) !important;">
                <label class="text-muted small d-block mb-1">Endereço de Faturamento</label>
                <span class="text-body small">
                    {{ $invoice->client->street }}, {{ $invoice->client->number }}<br>
                    {{ $invoice->client->city }} - {{ $invoice->client->state }}
                </span>
            </div>
        </div>
    </div>

    <!-- Items list and totals -->
    <div class="col-md-8">
        <div class="d-flex flex-column gap-4">
            <!-- Items list card -->
            <div class="enterprise-card mb-0">
                <div class="fw-bold text-title border-bottom pb-2 mb-3" style="font-size: 0.95rem; border-color: var(--border-light) !important;">
                    <i class="fa-solid fa-list-check me-2 text-muted"></i>Itens Faturados
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Produto / Serviço</th>
                                <th class="text-center">Medida</th>
                                <th class="text-end">Preço Unit.</th>
                                <th class="text-center">Quantidade</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $subtotal = 0; @endphp
                            @foreach($invoice->quote->items as $item)
                                @php $subtotal += $item->total_price; @endphp
                                <tr>
                                    <td class="fw-semibold text-title">{{ $item->product->name }}</td>
                                    <td class="text-center"><span class="badge bg-secondary py-1 px-2">{{ $item->product->unit }}</span></td>
                                    <td class="text-end">{{ $item->formatted_unit_price }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end fw-bold text-title">{{ $item->formatted_total_price }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Financial Totals card -->
            <div class="enterprise-card mb-0">
                <div class="fw-bold text-title border-bottom pb-2 mb-3" style="font-size: 0.95rem; border-color: var(--border-light) !important;">
                    <i class="fa-solid fa-calculator me-2 text-muted"></i>Detalhamento Financeiro
                </div>

                <div class="row justify-content-end">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal dos Itens:</span>
                            <span class="text-title fw-semibold">R$ {{ number_format($subtotal, 2, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted text-danger">Desconto Concedido:</span>
                            <span class="text-danger fw-semibold">- {{ $invoice->quote->formatted_discount }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Taxas / Impostos ({{ $invoice->quote->formatted_tax }}):</span>
                            @php 
                                $subtotalWithDiscount = max(0, $subtotal - $invoice->quote->discount);
                                $taxAmount = $subtotalWithDiscount * ($invoice->quote->tax / 100);
                            @endphp
                            <span class="text-warning fw-semibold">R$ {{ number_format($taxAmount, 2, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color: var(--border-color) !important;">
                            <span class="fw-bold fs-5 text-title">Valor Líquido Faturado:</span>
                            <span class="fw-bold fs-5 text-success">{{ $invoice->formatted_total_amount }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
