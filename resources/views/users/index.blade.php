@extends('layouts.app')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Usuários</li>
@endsection

@section('content')
<div class="enterprise-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="m-0 text-title">Usuários do Sistema</h5>
            <p class="text-muted small m-0">Administre o acesso dos funcionários (Admin apenas).</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-user-plus me-1"></i> Novo Usuário
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Empresa</th>
                    <th>Nível de Acesso (Role)</th>
                    <th class="text-end" style="width: 200px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="fw-bold text-title">
                            {{ $user->name }}
                            @if(auth()->id() === $user->id)
                                <span class="badge bg-secondary ms-1 fw-normal text-muted" style="font-size: 0.65rem;">Você</span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? 'Não informado' }}</td>
                        <td>{{ $user->company?->name ?? 'Sem Associação' }}</td>
                        <td>
                            <span class="role-pill role-pill-{{ $user->role }}">{{ $user->role }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-secondary me-1 py-1">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Editar
                            </a>
                            @if(auth()->id() !== $user->id)
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja realmente excluir este usuário?')">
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
                        <td colspan="5" class="text-center py-4 text-muted">
                            Nenhum usuário cadastrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
