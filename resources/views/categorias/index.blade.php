<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerir Categorias | Gestão de Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
    <style>
        .bg-custom {
            background-image: url("{{ asset('images/background-biblioteca.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
        }
    </style>
</head>

<body class="bg-custom">
    <!-- Estrutura e conteúdos da Navbar vertical -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample"
        aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasExampleLabel">Menu de Opções</h5>
            <button type="button" class="btn btn-close btn-outline-danger" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div>
                Aqui você escolherá as diferentes opções para navegar por diferentes páginas da gestão
                de Biblioteca.
            </div>
            <div class="dropdown mt-4">
                <ul class="list-unstyled">
                    <div class="d-flex flex-column gap-2">
                        <li><a class="btn btn-primary w-100" href="{{ route('biblioteca.index') }}">Sessão principal</a></li>
                        <li><a class="btn btn-primary w-100" href="leitores">Leitores</a></li>
                        <li><a class="btn btn-primary w-100" href="categorias">Categorias</a></li>
                    </div>
                </ul>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
            <h2 class="text-black">Gestão de Categorias</h2>
            <button class="btn btn-dark" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample"
                aria-controls="offcanvasExample">
                <strong>Menu</strong>
            </button>
        </div>

        @if(session('sucesso'))
        <div class="alert alert-success">{{ session('sucesso') }}</div>
        @endif

        <div class="row">
            <!-- Formulário de Cadastro -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 p-4">
                    <h4 class="mb-3">Nova Categoria</h4>
                    <form action="{{ route('categorias.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome da Categoria</label>
                            <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror" value="{{ old('nome') }}" required>
                            @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Salvar Categoria</button>
                    </form>
                </div>
            </div>

            <!-- Tabela de Listagem -->
            <div class="col-md-8">
                <div class="card shadow-sm border-0 p-4">
                    <h4 class="mb-3">Categorias Cadastradas</h4>
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Criado em</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categorias as $categoria)
                            <tr>
                                <td>{{ $categoria->nome }}</td>
                                <td>{{ $categoria->created_at->format('d/m/Y || H:i') ?? 'N/A' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Nenhuma categoria cadastrada.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>