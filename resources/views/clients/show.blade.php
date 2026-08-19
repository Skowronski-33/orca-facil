@extends('layouts.app')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('clients.index') }}">Clientes</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $client->name }}</li>
@endsection

@section('content')
<div class="row g-4">
    <!-- Profile Info Card -->
    <div class="col-md-4">
        <div class="enterprise-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2" style="border-color: var(--border-light) !important;">
                <h6 class="m-0 text-title"><i class="fa-solid fa-address-card me-2 text-muted"></i>Perfil do Cliente</h6>
            </div>
            
            <div class="mb-3">
                <label class="text-muted small d-block">Razão Social / Nome</label>
                <span class="fw-bold text-title fs-5">{{ $client->name }}</span>
            </div>

            <div class="mb-3">
                <label class="text-muted small d-block">Documento (CPF/CNPJ)</label>
                <span class="text-title fw-medium">{{ $client->document }}</span>
            </div>

            <div class="mb-3">
                <label class="text-muted small d-block">E-mail</label>
                <span class="text-title">{{ $client->email }}</span>
            </div>

            <div class="mb-3">
                <label class="text-muted small d-block">Telefone</label>
                <span class="text-title">{{ $client->phone }}</span>
            </div>

            <div class="border-top pt-3 mt-3" style="border-color: var(--border-light) !important;">
                <h6 class="text-title mb-2" style="font-size: 0.9rem;"><i class="fa-solid fa-location-dot me-2 text-muted"></i>Localização</h6>
                <div class="text-body small">
                    {{ $client->street }}, {{ $client->number }}<br>
                    {{ $client->city }} - {{ $client->state }}
                </div>
            </div>

            @if(auth()->user()->isAdmin() || auth()->user()->isGerente())
                <div class="border-top pt-3 mt-4 text-end" style="border-color: var(--border-light) !important;">
                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-secondary">
                        <i class="fa-solid fa-pen-to-square me-1"></i> Editar Dados
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- History list -->
    <div class="col-md-8">
        <div class="enterprise-card h-100">
            <h6 class="text-title mb-4 border-bottom pb-2" style="border-color: var(--border-light) !important;">
                <i class="fa-solid fa-history me-2 text-muted"></i>Histórico de Orçamentos
            </h6>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Número</th>
                            <th>Data</th>
                            <th>Valor Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($client->quotes as $quote)
                            <tr>
                                <td>
                                    <a href="{{ route('quotes.show', $quote) }}" class="fw-bold text-decoration-none">
                                        {{ $quote->quote_number }}
                                    </a>
                                </td>
                                <td>{{ $quote->created_at->format('d/m/Y') }}</td>
                                <td class="fw-bold text-title">{{ $quote->formatted_total_amount }}</td>
                                <td>
                                    <span class="badge-status badge-{{ $quote->status }}">{{ $quote->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Nenhum orçamento emitido para este cliente.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
