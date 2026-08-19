@extends('layouts.app')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Orçamentos</li>
@endsection

@section('content')
<div class="enterprise-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="m-0 text-title">Orçamentos</h5>
            <p class="text-muted small m-0">Gerencie propostas comerciais e orçamentos do sistema.</p>
        </div>
        <a href="{{ route('quotes.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-1"></i> Novo Orçamento
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Cliente</th>
                    <th>Criador</th>
                    <th>Validade</th>
                    <th>Valor Total</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 280px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($quotes as $quote)
                    <tr>
                        <td class="fw-bold text-title">{{ $quote->quote_number }}</td>
                        <td>{{ $quote->client->name }}</td>
                        <td>{{ $quote->user->name }}</td>
                        <td>{{ $quote->validity_date->format('d/m/Y') }}</td>
                        <td class="fw-bold text-title">{{ $quote->formatted_total_amount }}</td>
                        <td>
                            <span class="badge-status badge-{{ $quote->status }}">{{ $quote->status }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('quotes.show', $quote) }}" class="btn btn-sm btn-secondary py-1 me-1">
                                <i class="fa-solid fa-eye me-1"></i> Ver
                            </a>

                            <!-- Convert to Invoice button (only Admin & Gerente, and status != approved/cancelled) -->
                            @if((auth()->user()->isAdmin() || auth()->user()->isGerente()) && !in_array($quote->status, ['aprovado', 'cancelado']))
                                <form action="{{ route('quotes.convert', $quote) }}" method="POST" class="d-inline me-1">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success py-1" style="background-color: #16a34a; border-color: #16a34a;">
                                        <i class="fa-solid fa-file-invoice-dollar me-1"></i> Faturar
                                    </button>
                                </form>
                            @endif

                            <!-- Edit button (restricted by status and creator/role) -->
                            @if(!in_array($quote->status, ['aprovado', 'cancelado']))
                                @if(!auth()->user()->isAtendente() || $quote->user_id === auth()->id())
                                    <a href="{{ route('quotes.edit', $quote) }}" class="btn btn-sm btn-secondary py-1 me-1" title="Editar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                @endif
                            @endif

                            <!-- Delete button (restricted by status and creator/role) -->
                            @if($quote->status !== 'aprovado')
                                @if(!auth()->user()->isAtendente() || $quote->user_id === auth()->id())
                                    <form action="{{ route('quotes.destroy', $quote) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja realmente excluir este orçamento?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger py-1" style="background-color: #ef4444; border-color: #ef4444;" title="Excluir">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Nenhum orçamento cadastrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
