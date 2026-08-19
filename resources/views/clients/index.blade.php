@extends('layouts.app')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Clientes</li>
@endsection

@section('content')
<div class="enterprise-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="m-0 text-title">Clientes</h5>
            <p class="text-muted small m-0">Gerencie a base de clientes do sistema.</p>
        </div>
        @if(auth()->user()->isAdmin() || auth()->user()->isGerente())
            <a href="{{ route('clients.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i> Novo Cliente
            </a>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Documento</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Cidade/UF</th>
                    <th class="text-end" style="width: 250px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                    <tr>
                        <td class="fw-bold text-title">{{ $client->name }}</td>
                        <td>{{ $client->document }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->phone }}</td>
                        <td>{{ $client->city }}/{{ $client->state }}</td>
                        <td class="text-end">
                            <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-secondary me-1 py-1">
                                <i class="fa-solid fa-eye me-1"></i> Ver
                            </a>
                            
                            @if(auth()->user()->isAdmin() || auth()->user()->isGerente())
                                <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-secondary me-1 py-1">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Editar
                                </a>
                                <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja realmente excluir este cliente?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger py-1" style="background-color: #ef4444; border-color: #ef4444;">
                                        <i class="fa-solid fa-trash me-1"></i> Excluir
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Nenhum cliente cadastrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
