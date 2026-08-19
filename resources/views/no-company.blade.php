<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso Restrito - OrçaFácil</title>
    
    <!-- Google Fonts: Inter & Roboto -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f1f5f9;
            color: #334155;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .no-company-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            max-width: 480px;
            width: 100%;
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .icon-box {
            font-size: 3rem;
            color: #64748b;
            margin-bottom: 1.5rem;
        }

        h4 {
            font-family: 'Inter', sans-serif;
            color: #0f172a;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        p {
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .btn-slate {
            background-color: #1e293b;
            color: #ffffff;
            border: none;
            padding: 0.6rem 1.5rem;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.15s ease;
        }

        .btn-slate:hover {
            background-color: #0f172a;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <div class="no-company-card">
        <div class="icon-box">
            <i class="fa-solid fa-building-circle-exclamation"></i>
        </div>
        
        <h4>Associação Pendente</h4>
        
        <p>
            Olá, <strong>{{ auth()->user()->name }}</strong>.<br>
            Sua conta ainda não está vinculada a nenhuma empresa no sistema. 
            Entre em contato com o administrador ou com seu gerente para associar seu perfil a uma empresa e liberar o acesso.
        </p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-slate">
                <i class="fa-solid fa-right-from-bracket me-2"></i>Sair da Conta
            </button>
        </form>
    </div>

</body>
</html>
