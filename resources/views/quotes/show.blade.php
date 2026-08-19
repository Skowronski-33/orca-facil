@extends('layouts.app')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('quotes.index') }}">Orçamentos</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $quote->quote_number }}</li>
@endsection

@section('content')
<div class="row g-4">
    <!-- Header Summary Card -->
    <div class="col-12">
        <div class="enterprise-card mb-0">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="text-muted small fw-semibold">Identificador do Orçamento</span>
                    <h3 class="m-0 fw-bold text-title">{{ $quote->quote_number }}</h3>
                    <div class="small text-muted mt-1">
                        Criado por <strong>{{ $quote->user->name }}</strong> em {{ $quote->created_at->format('d/m/Y \à\s H:i') }}
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="badge-status badge-{{ $quote->status }} py-2 px-3 fs-7">
                        {{ $quote->status }}
                    </span>

                    <a href="{{ route('quotes.pdf', $quote) }}" target="_blank" class="btn btn-secondary">
                        <i class="fa-solid fa-file-pdf me-1 text-danger"></i> Imprimir PDF
                    </a>

                    @if(!in_array($quote->status, ['aprovado', 'cancelado']))
                        @if(!auth()->user()->isAtendente() || $quote->user_id === auth()->id())
                            <a href="{{ route('quotes.edit', $quote) }}" class="btn btn-slate">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Editar
                            </a>
                        @endif
                    @endif

                    <a href="{{ route('quotes.index') }}" class="btn btn-secondary">
                        Voltar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Dados do Cliente Card -->
    <div class="col-md-4">
        <div class="enterprise-card h-100 mb-0">
            <div class="fw-bold text-title border-bottom pb-2 mb-3" style="font-size: 0.95rem; border-color: var(--border-light) !important;">
                <i class="fa-solid fa-address-card me-2 text-muted"></i>Dados do Cliente
            </div>

            <div class="mb-3">
                <label class="text-muted small d-block">Razão Social / Nome</label>
                <span class="fw-bold text-title">
                    <a href="{{ route('clients.show', $quote->client) }}" class="text-decoration-none">
                        {{ $quote->client->name }}
                    </a>
                </span>
            </div>

            <div class="mb-3">
                <label class="text-muted small d-block">Documento (CPF/CNPJ)</label>
                <span class="text-title">{{ $quote->client->document }}</span>
            </div>

            <div class="mb-3">
                <label class="text-muted small d-block">E-mail</label>
                <span class="text-title">{{ $quote->client->email }}</span>
            </div>

            <div class="mb-3">
                <label class="text-muted small d-block">Telefone</label>
                <span class="text-title">{{ $quote->client->phone }}</span>
            </div>

            <div class="border-top pt-3 mt-3" style="border-color: var(--border-light) !important;">
                <label class="text-muted small d-block mb-1">Endereço de Entrega</label>
                <span class="text-body small">
                    {{ $quote->client->street }}, {{ $quote->client->number }}<br>
                    {{ $quote->client->city }} - {{ $quote->client->state }}
                </span>
            </div>

            <div class="border-top pt-3 mt-3" style="border-color: var(--border-light) !important;">
                <label class="text-muted small d-block">Data Limite de Validade</label>
                <span class="text-title fw-bold {{ $quote->validity_date->isPast() ? 'text-danger' : '' }}">
                    {{ $quote->validity_date->format('d/m/Y') }}
                    @if($quote->validity_date->isPast())
                        <span class="badge bg-danger ms-1 text-white" style="font-size: 0.65rem;">VENCIDO</span>
                    @endif
                </span>
            </div>

            @if($quote->status === 'aprovado' && $quote->invoice)
                <div class="alert alert-success border-0 py-2 small shadow-sm mt-3" style="background-color: #dcfce7; color: #16a34a;">
                    <i class="fa-solid fa-circle-check me-1"></i> Faturado na
                    <a href="{{ route('invoices.show', $quote->invoice) }}" class="fw-bold text-success text-decoration-underline ms-1">
                        Nota {{ $quote->invoice->invoice_number }}
                    </a>
                </div>
            @endif

            <!-- Invoice Conversion button -->
            @if((auth()->user()->isAdmin() || auth()->user()->isGerente()) && !in_array($quote->status, ['aprovado', 'cancelado']))
                <div class="border-top pt-3 mt-4" style="border-color: var(--border-light) !important;">
                    <form action="{{ route('quotes.convert', $quote) }}" method="POST" onsubmit="return confirm('Confirmar faturamento deste orçamento?')">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 py-2" style="background-color: #16a34a; border-color: #16a34a;">
                            <i class="fa-solid fa-file-invoice-dollar me-1"></i> Aprovar e Faturar Nota
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- Itens do Orçamento & Totais Cards -->
    <div class="col-md-8">
        <div class="d-flex flex-column gap-4">
            <!-- Itens Card -->
            <div class="enterprise-card mb-0">
                <div class="fw-bold text-title border-bottom pb-2 mb-3" style="font-size: 0.95rem; border-color: var(--border-light) !important;">
                    <i class="fa-solid fa-list-check me-2 text-muted"></i>Itens do Orçamento
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Item / Descrição</th>
                                <th class="text-center">Medida</th>
                                <th class="text-end">Preço Unit.</th>
                                <th class="text-center">Qtd.</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $subtotal = 0; @endphp
                            @foreach($quote->items as $item)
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

            <!-- Totais Card -->
            <div class="enterprise-card mb-0">
                <div class="fw-bold text-title border-bottom pb-2 mb-3" style="font-size: 0.95rem; border-color: var(--border-light) !important;">
                    <i class="fa-solid fa-calculator me-2 text-muted"></i>Detalhamento de Valores
                </div>

                <div class="row justify-content-end">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal dos Itens:</span>
                            <span class="text-title fw-semibold">R$ {{ number_format($subtotal, 2, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted text-danger">Desconto:</span>
                            <span class="text-danger fw-semibold">- {{ $quote->formatted_discount }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Taxas / Impostos ({{ $quote->formatted_tax }}):</span>
                            @php 
                                $subtotalWithDiscount = max(0, $subtotal - $quote->discount);
                                $taxAmount = $subtotalWithDiscount * ($quote->tax / 100);
                            @endphp
                            <span class="text-warning fw-semibold">R$ {{ number_format($taxAmount, 2, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color: var(--border-color) !important;">
                            <span class="fw-bold fs-5 text-title">Valor Total Líquido:</span>
                            <span class="fw-bold fs-5 text-success">{{ $quote->formatted_total_amount }}</span>
                        </div>
                    </div>
                </div>

                @if($quote->observations)
                    <div class="border-top pt-3 mt-4" style="border-color: var(--border-light) !important;">
                        <h6 class="text-muted small mb-2 fw-semibold">Termos e Condições</h6>
                        <div class="p-3 rounded bg-light small text-muted" style="white-space: pre-line;">
                            {{ $quote->observations }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
