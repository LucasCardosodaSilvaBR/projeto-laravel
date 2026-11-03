<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | Gestão de Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
    
</head>
<body class="bg-secondary">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <section class="card border-5 border-dark shadow-sm w-100" style="max-width: 440px;">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="fs-1" aria-hidden="true">📚</div>
                    <h1 class="h3 mt-2">Bem-vindo à biblioteca</h1>
                    <p class="text-muted mb-0">Entre para acessar o sistema de gestão.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label"><strong>E-mail:</strong></label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autocomplete="email" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label"><strong>Senha:</strong></label>
                        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-check mb-4">
                        <input id="remember" type="checkbox" name="remember" value="1" class="form-check-input">
                        <label for="remember" class="form-check-label">Manter conectado</label>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Entrar</button>
                </form>

                <p class="text-center text-muted mt-4 mb-0">
                    Ainda não tem uma conta? <a href="{{ route('register') }}">Cadastre-se</a>
                </p>
            </div>
        </section>
    </main>
</body>
</html>
