@extends('layouts.app')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Empresas</li>
@endsection

@section('content')
<div class="enterprise-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="m-0 text-title">Empresas</h5>
            @if(auth()->user()->isAdmin())
                <p class="text-muted small m-0">Gerencie todas as empresas registradas no sistema.</p>
            @else
                <p class="text-muted small m-0">Consulte os dados cadastrados da sua empresa.</p>
            @endif
        </div>
        
        @if(auth()->user()->isAdmin())
            <a href="{{ route('companies.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i> Nova Empresa
            </a>
        @elseif(auth()->user()->isGerente() && !auth()->user()->company_id)
            <a href="{{ route('companies.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i> Cadastrar Empresa
            </a>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th style="width: 80px;">Logo</th>
                    <th>Nome</th>
                    <th>CNPJ</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Site</th>
                    <th class="text-end" style="width: 200px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($companies as $company)
                    <tr>
                        <td>
                            @if($company->logo)
                                <img src="{{ asset('storage/' . $company->logo) }}" alt="Logo" class="rounded border" style="height: 32px; width: 48px; object-fit: contain; background: #fff;">
                            @else
                                <div class="rounded border d-flex align-items-center justify-content-center bg-light text-muted" style="height: 32px; width: 48px; font-size: 0.7rem;">
                                    Sem Logo
                                </div>
                            @endif
                        </td>
                        <td class="fw-bold text-title">{{ $company->name }}</td>
                        <td>{{ $company->cnpj ?? '-' }}</td>
                        <td>{{ $company->email ?? '-' }}</td>
                        <td>{{ $company->phone ?? '-' }}</td>
                        <td>
                            @if($company->website)
                                <a href="http://{{ $company->website }}" target="_blank" class="text-decoration-none">
                                    {{ $company->website }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('companies.edit', $company) }}" class="btn btn-sm btn-secondary me-1 py-1">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Editar
                            </a>
                            
                            @if(auth()->user()->isAdmin())
                                <form action="{{ route('companies.destroy', $company) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja realmente excluir esta empresa? Todos os usuários vinculados serão removidos!')">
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
                        <td colspan="7" class="text-center py-4 text-muted">
                            Nenhuma empresa cadastrada.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
