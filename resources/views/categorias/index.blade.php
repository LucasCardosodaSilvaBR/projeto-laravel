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
            background-repeat: repeat;
            height: 100vh;
        }
    </style>
</head>

<body class="bg-custom">
    <!-- Estrutura e conteúdos da Navbar vertical -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasExampleLabel">Menu de Opções</h5>
            <button type="button" class="btn btn-close btn-outline-danger" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div>
                Aqui você escolherá as diferentes opções para navegar por diferentes páginas da gestão
                de Biblioteca.
            </div>
            <div class="dropdown mt-4">
                <ul class="list-unstyled">
                    <div class="d-flex flex-column gap-2">
                        <li><a class="btn btn-primary w-100" href="{{ route('biblioteca.index') }}">Sessão principal</a>
                        </li>
                        <li><a class="btn btn-primary w-100" href="leitores">Leitores</a></li>
                        <li><a class="btn btn-primary w-100" href="categorias">Categorias</a></li>
                        <li><a class="btn btn-primary w-100" href="estatisticas">Estatísticas</a></li>

                    </div>
                </ul>
            </div>
        </div>
    </div>

    <div class="container p-4 bg-white rounded shadow-sm mt-5">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <!-- Botão para acionar a Navbar vertical -->
            <button class="btn btn-dark mb-3" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
                <strong>Menu</strong>
            </button>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted"><img src="{{ asset('images/icone-usuario.png') }}" alt="Ícone de Usuário"
                        class="img-fluid" style="max-width: 50px;"> Olá, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Sair</button>
                </form>
            </div>
        </div>

        <h1 class="mb-4">📋 Painel de Categorias</h1>



        @if(session('sucesso'))
            <div class="alert alert-success">{{ session('sucesso') }}</div>
        @endif

        <div class="row">
            <!-- Formulário de Cadastro -->
            <div class="col-md-4">
                <div class="card shadow border-0 p-3">
                    <div class="card-header bg-white">
                        <h4>Nova Categoria</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('categorias.store') }}" method="POST">
                            @csrf
                            <div class="mb-3 mt-2">
                                <label for="nome" class="form-label fw-bold">Nome da Categoria:</label>
                                <input type="text" name="nome" class="form-control @error('nome') is-invalid @enderror"
                                    value="{{ old('nome') }}" placeholder="Ex: Romance" required>
                                @error('nome')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-bold">Salvar Categoria</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabela de Listagem -->
            <div class="col-md-8">
                <div class="card shadow border-0 p-3">
                    <div class="card-header bg-white">
                        <h4>Categorias Cadastradas</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th class="bg-secondary text-white">Nome</th>
                                        <th class="bg-secondary text-white">Criado em</th>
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
                                            <td colspan="3" class="text-center text-muted">Nenhuma categoria cadastrada.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>