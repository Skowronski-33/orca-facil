@extends('layouts.app')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    
    <!-- Title -->
    <div class="mb-4">
        <h4 class="m-0 text-title">Painel de Indicadores</h4>
        <p class="text-muted small m-0">Resumo operacional do sistema OrçaFácil.</p>
    </div>

    <!-- 4 Metrics Cards -->
    <div class="row g-4 mb-4">
        <!-- Clients -->
        <div class="col-md-3">
            <div class="enterprise-card d-flex align-items-center justify-content-between p-4 m-0">
                <div>
                    <div class="text-muted small text-uppercase fw-semibold">Total de Clientes</div>
                    <h3 class="m-0 mt-1 fw-bold text-title">{{ $stats['total_clients'] }}</h3>
                </div>
                <div class="fs-3 text-muted">
                    <i class="fa-solid fa-users text-primary opacity-75"></i>
                </div>
            </div>
        </div>

        <!-- Products -->
        <div class="col-md-3">
            <div class="enterprise-card d-flex align-items-center justify-content-between p-4 m-0">
                <div>
                    <div class="text-muted small text-uppercase fw-semibold">Total de Produtos</div>
                    <h3 class="m-0 mt-1 fw-bold text-title">{{ $stats['total_products'] }}</h3>
                </div>
                <div class="fs-3 text-muted">
                    <i class="fa-solid fa-boxes-stacked text-success opacity-75"></i>
                </div>
            </div>
        </div>

        <!-- Quotes -->
        <div class="col-md-3">
            <div class="enterprise-card d-flex align-items-center justify-content-between p-4 m-0">
                <div>
                    <div class="text-muted small text-uppercase fw-semibold">Orçamentos Criados</div>
                    <h3 class="m-0 mt-1 fw-bold text-title">{{ $stats['total_quotes'] }}</h3>
                </div>
                <div class="fs-3 text-muted">
                    <i class="fa-solid fa-file-signature text-warning opacity-75"></i>
                </div>
            </div>
        </div>

        <!-- Invoices -->
        <div class="col-md-3">
            <div class="enterprise-card d-flex align-items-center justify-content-between p-4 m-0">
                <div>
                    <div class="text-muted small text-uppercase fw-semibold">Notas Emitidas</div>
                    <h3 class="m-0 mt-1 fw-bold text-title">{{ $stats['total_invoices'] }}</h3>
                </div>
                <div class="fs-3 text-muted">
                    <i class="fa-solid fa-file-invoice text-info opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Quotes Table -->
    <div class="enterprise-card">
        <h5 class="mb-4 text-title"><i class="fa-solid fa-clock-history me-2 text-muted"></i>Últimos 5 Orçamentos Criados</h5>
        
        @php
            $latestQuotes = \App\Models\Quote::with('client')->orderBy('id', 'desc')->take(5)->get();
        @endphp

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Cliente</th>
                        <th>Validade</th>
                        <th>Valor Total</th>
                        <th>Status</th>
                        <th class="text-end">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestQuotes as $quote)
                        <tr>
                            <td class="fw-bold text-title">{{ $quote->quote_number }}</td>
                            <td>{{ $quote->client->name }}</td>
                            <td>{{ $quote->validity_date->format('d/m/Y') }}</td>
                            <td class="fw-bold text-title">{{ $quote->formatted_total_amount }}</td>
                            <td>
                                <span class="badge-status badge-{{ $quote->status }}">{{ $quote->status }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('quotes.show', $quote) }}" class="btn btn-sm btn-secondary py-1 px-2" style="font-size: 0.8rem;">
                                    <i class="fa-solid fa-eye"></i> Detalhes
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Nenhum orçamento encontrado no sistema.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
