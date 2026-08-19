<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>OrçaFácil - Painel Corporativo</title>
    
    <!-- Google Fonts: Inter (headings) & Roboto (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    
    <!-- Enterprise Custom CSS -->
    <style>
        :root {
            --bg-color: #f1f5f9; /* Slate 100 */
            --sidebar-bg: #0f172a; /* Slate 900 */
            --sidebar-hover: #1e293b; /* Slate 800 */
            --card-bg: #ffffff;
            --text-title: #0f172a;
            --text-body: #334155; /* Slate 700 */
            --text-muted: #64748b; /* Slate 500 */
            --border-color: #cbd5e1; /* Slate 300 */
            --border-light: #e2e8f0; /* Slate 200 */
            
            --primary-color: #2563eb; /* Blue 600 */
            --primary-hover: #1d4ed8; /* Blue 700 */
            --secondary-bg: #e2e8f0; /* Slate 200 */
            --secondary-text: #1e293b;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
        }

        h1, h2, h3, h4, h5, h6, .font-title {
            font-family: 'Inter', sans-serif;
            color: var(--text-title);
            font-weight: 600;
        }

        /* Sidebar Styling */
        .sidebar {
            background-color: var(--sidebar-bg);
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            border-right: 1px solid var(--border-light);
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            font-family: 'Inter', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
        }

        .sidebar-brand i {
            font-size: 1.4rem;
            color: var(--primary-color);
        }

        .nav-menu {
            padding: 1rem 0;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .nav-menu-item {
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            color: #94a3b8; /* Slate 400 */
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.15s ease;
        }

        .nav-menu-item:hover, .nav-menu-item.active {
            color: #ffffff;
            background-color: var(--sidebar-hover);
        }

        .nav-menu-item i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        /* Main Content Wrapper */
        .content-wrapper {
            margin-left: 260px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            width: calc(100% - 260px);
        }

        /* Header / Topbar */
        .top-header {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-light);
            padding: 0.75rem 1.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        /* Breadcrumbs */
        .breadcrumb-container {
            display: flex;
            align-items: center;
        }
        .breadcrumb {
            margin: 0;
            padding: 0;
            background: transparent;
            font-size: 0.875rem;
        }
        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
        }
        .breadcrumb-item a:hover {
            text-decoration: underline;
        }
        .breadcrumb-item.active {
            color: var(--text-muted);
        }

        /* Main Content Area */
        .main-content {
            padding: 2rem;
            flex-grow: 1;
        }

        /* Enterprise Card styling */
        .enterprise-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
        }

        .enterprise-card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            color: var(--text-title);
            border-bottom: 1px solid var(--border-light);
            padding-bottom: 0.75rem;
        }

        /* Enterprise Table */
        .table {
            color: var(--text-body) !important;
            border-collapse: collapse;
            width: 100%;
        }

        .table th {
            background-color: #f8fafc !important; /* Slate 50 */
            color: var(--text-muted) !important;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--border-light) !important;
            padding: 0.75rem 1rem;
        }

        .table td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border-light);
            font-size: 0.9rem;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f8fafc;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f5f9;
        }

        /* Buttons */
        .btn {
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: 0.875rem;
            border-radius: 6px;
            padding: 0.5rem 1rem;
            transition: all 0.15s ease;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: #ffffff;
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
            color: #ffffff;
        }

        .btn-secondary {
            background-color: var(--secondary-bg);
            border-color: var(--secondary-bg);
            color: var(--secondary-text);
        }

        .btn-secondary:hover, .btn-secondary:focus {
            background-color: #cbd5e1 !important;
            border-color: #cbd5e1 !important;
            color: var(--secondary-text);
        }

        .btn-slate {
            background-color: #1e293b;
            border-color: #1e293b;
            color: #ffffff;
        }

        .btn-slate:hover, .btn-slate:focus {
            background-color: #0f172a !important;
            border-color: #0f172a !important;
            color: #ffffff;
        }

        /* Form Inputs */
        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-body);
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            color: var(--text-body);
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
            background-color: #ffffff;
            color: var(--text-body);
        }

        /* Badge Status */
        .badge-status {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .badge-rascunho { background-color: #e2e8f0; color: #475569; }
        .badge-pendente { background-color: #fef3c7; color: #d97706; }
        .badge-aprovado { background-color: #dcfce7; color: #16a34a; }
        .badge-cancelado { background-color: #fee2e2; color: #dc2626; }

        /* Role colored badge */
        .role-pill {
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.15rem 0.4rem;
            border-radius: 9999px;
            text-transform: uppercase;
        }
        .role-pill-admin { background-color: #fee2e2; color: #dc2626; }
        .role-pill-gerente { background-color: #f3e8ff; color: #9333ea; }
        .role-pill-atendente { background-color: #dbeafe; color: #2563eb; }

        /* Initials Avatar */
        .avatar-initials {
            width: 32px;
            height: 32px;
            background-color: #e2e8f0;
            color: #1e293b;
            font-weight: 600;
            font-size: 0.85rem;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-color);
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar fixed -->
    <div class="sidebar">
        <div class="sidebar-brand d-flex align-items-center gap-2">
            @if(auth()->user()->company && auth()->user()->company->logo)
                <img src="{{ asset('storage/' . auth()->user()->company->logo) }}" alt="Logo" class="rounded bg-white" style="height: 32px; max-width: 48px; object-fit: contain;">
            @else
                <i class="fa-solid fa-file-invoice-dollar text-primary"></i>
            @endif
            <span class="text-truncate text-white fw-bold" style="max-width: 170px;" title="{{ auth()->user()->company?->name ?? 'OrçaFácil' }}">
                {{ auth()->user()->company?->name ?? 'OrçaFácil' }}
            </span>
        </div>
        <div class="nav-menu">
            <a href="{{ route('dashboard') }}" class="nav-menu-item {{ Request::is('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
            
            <a href="{{ route('clients.index') }}" class="nav-menu-item {{ Request::is('clients*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> Clientes
            </a>
            
            <a href="{{ route('products.index') }}" class="nav-menu-item {{ Request::is('products*') ? 'active' : '' }}">
                <i class="fa-solid fa-boxes-stacked"></i> Produtos
            </a>
            
            <a href="{{ route('quotes.index') }}" class="nav-menu-item {{ Request::is('quotes*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-signature"></i> Orçamentos
            </a>
            
            @if(auth()->user()->isAdmin() || auth()->user()->isGerente())
                <a href="{{ route('invoices.index') }}" class="nav-menu-item {{ Request::is('invoices*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-invoice"></i> Notas Fiscais
                </a>
                
                <a href="{{ route('companies.index') }}" class="nav-menu-item {{ Request::is('companies*') ? 'active' : '' }}">
                    <i class="fa-solid fa-building"></i> Empresas
                </a>
            @endif
            
            @if(auth()->user()->isAdmin())
                <a href="{{ route('users.index') }}" class="nav-menu-item {{ Request::is('users*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-gear"></i> Usuários
                </a>
            @endif
        </div>
    </div>

    <!-- Content Area Wrapper -->
    <div class="content-wrapper">
        <!-- Top Sticky Header -->
        <div class="top-header">
            <div class="breadcrumb-container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        @yield('breadcrumbs')
                    </ol>
                </nav>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-md-flex align-items-center gap-2">
                    <span class="fw-medium text-title small">{{ auth()->user()->name }}</span>
                    <span class="role-pill role-pill-{{ auth()->user()->role }}">{{ auth()->user()->role }}</span>
                </div>
                
                <div class="avatar-initials">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 text-muted hover-primary" title="Sair do sistema">
                        <i class="fa-solid fa-right-from-bracket fs-5"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Workspace -->
        <div class="main-content d-flex flex-column justify-content-between">
            <div>
                <!-- Alert notifications -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 py-2 small" role="alert" style="background-color: #dcfce7; color: #16a34a;">
                        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="font-size: 0.75rem; padding: 0.85rem;"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 py-2 small" role="alert" style="background-color: #fee2e2; color: #dc2626;">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="font-size: 0.75rem; padding: 0.85rem;"></button>
                    </div>
                @endif

                @yield('content')
            </div>

            <!-- Footer -->
            @if(auth()->user()->company)
                <footer class="mt-5 pt-3 border-top text-center text-muted small" style="border-color: var(--border-light) !important; font-size: 0.8rem;">
                    <strong>{{ auth()->user()->company->name }}</strong>
                    @if(auth()->user()->company->cnpj) | CNPJ: {{ auth()->user()->company->cnpj }} @endif
                    @if(auth()->user()->company->phone) | Tel: {{ auth()->user()->company->phone }} @endif
                    @if(auth()->user()->company->email) | E-mail: {{ auth()->user()->company->email }} @endif
                    @if(auth()->user()->company->website) | Site: {{ auth()->user()->company->website }} @endif
                </footer>
            @endif
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
