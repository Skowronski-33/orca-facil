@extends('layouts.app')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Notas Fiscais</li>
@endsection

@section('content')
<div class="enterprise-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="m-0 text-title">Notas Fiscais Emitidas</h5>
            <p class="text-muted small m-0">Lista de pedidos faturados e notas fiscais geradas.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Número da Nota</th>
                    <th>Orçamento Ref.</th>
                    <th>Cliente</th>
                    <th>Data de Emissão</th>
                    <th>Total Faturado</th>
                    <th class="text-end" style="width: 220px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td class="fw-bold text-title">
                            <i class="fa-solid fa-receipt me-1 text-success"></i> {{ $invoice->invoice_number }}
                        </td>
                        <td>
                            <a href="{{ route('quotes.show', $invoice->quote) }}" class="text-decoration-none">
                                {{ $invoice->quote->quote_number }}
                            </a>
                        </td>
                        <td>{{ $invoice->client->name }}</td>
                        <td>{{ $invoice->issued_date->format('d/m/Y') }}</td>
                        <td class="fw-bold text-success">{{ $invoice->formatted_total_amount }}</td>
                        <td class="text-end">
                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-secondary me-1 py-1">
                                <i class="fa-solid fa-eye me-1"></i> Detalhes
                            </a>
                            <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" class="btn btn-sm btn-secondary py-1 text-danger">
                                <i class="fa-solid fa-file-pdf me-1"></i> PDF
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Nenhuma nota fiscal emitida.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
