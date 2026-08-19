<x-guest-layout>
    <!-- Session Status -->
    @if(session('status'))
        <div class="alert alert-info border-0 py-2 small shadow-sm text-center mb-3" style="background-color: #dbeafe; color: #1e40af;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label text-uppercase tracking-wider">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                   class="form-control @error('email') is-invalid @enderror">
            @error('email')
                <div class="invalid-feedback d-block mt-1 small text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label text-uppercase tracking-wider">Senha</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" 
                   class="form-control @error('password') is-invalid @enderror">
            @error('password')
                <div class="invalid-feedback d-block mt-1 small text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="remember_me" name="remember">
            <label class="form-check-label text-muted small" for="remember_me">
                Lembrar credenciais
            </label>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn-slate">
                Entrar no Sistema
            </button>
        </div>
    </form>
</x-guest-layout>
