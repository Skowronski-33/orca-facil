@extends('layouts.app')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Produtos</li>
@endsection

@section('content')
<div class="enterprise-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="m-0 text-title">Catálogo de Produtos e Serviços</h5>
            <p class="text-muted small m-0">Consulte e gerencie os itens e preços do catálogo.</p>
        </div>
        @if(auth()->user()->isAdmin() || auth()->user()->isGerente())
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i> Novo Item
            </a>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Medida</th>
                    <th>Preço Unitário</th>
                    @if(auth()->user()->isAdmin() || auth()->user()->isGerente())
                        <th class="text-end" style="width: 200px;">Ações</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="fw-bold text-title">{{ $product->name }}</td>
                        <td style="max-width: 320px;" class="text-truncate text-muted">{{ $product->description }}</td>
                        <td><span class="badge bg-secondary py-1 px-2">{{ $product->unit }}</span></td>
                        <td class="fw-bold text-success">{{ $product->formatted_price }}</td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isGerente())
                            <td class="text-end">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-secondary me-1 py-1">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Editar
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja realmente excluir este item?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger py-1" style="background-color: #ef4444; border-color: #ef4444;">
                                        <i class="fa-solid fa-trash me-1"></i> Excluir
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Nenhum item cadastrado no catálogo.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
