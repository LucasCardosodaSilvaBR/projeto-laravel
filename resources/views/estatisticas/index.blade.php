<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estatísticas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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
                        <li><a class="btn btn-primary w-100" href="{{ route('biblioteca.index') }}">Sessão
                                principal</a></li>
                        <li><a class="btn btn-primary w-100" href="leitores">Leitores</a></li>
                        <li><a class="btn btn-primary w-100" href="categorias">Categorias</a></li>
                        <li><a class="btn btn-primary w-100" href="estatisticas">Estatísticas</a></li>

                    </div>
                </ul>
            </div>
        </div>
    </div>
    <div class="container p-5 bg-white rounded-4">
        <!-- Cabeçalho -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0">Estatísticas de Empréstimos</h2>
                <small class="text-muted">Distribuição por livros e categorias.</small>
            </div>
            <button class="btn btn-dark mb-3" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
                <strong>Menu</strong>
            </button>
        </div>

        <!-- Card de Resumo Geral -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3" style="background-color: #FFE9E1;">
                    <h6 class="text-uppercase small mb-1">Total Geral de Empréstimos</h6>
                    <h3 class="mb-0 fw-bold">{{ $totalEmprestimos }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3" style="background-color: #FFE9E1;">
                    <h6 class="text-uppercase small mb-1">Categorias Analisadas</h6>
                    <h3 class="mb-0 fw-bold">{{ $categorias->count() }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3" style="background-color: #FFE9E1;">
                    <h6 class="text-uppercase small mb-1">Livros Únicos no Acervo</h6>
                    <h3 class="mb-0 fw-bold">{{ $livros->count() }}</h3>
                </div>
            </div>
        </div>
         <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3" style="background-color: #FFE9E1;">
                    <h6 class="text-uppercase small mb-1">Cópias Totais</h6>
                    <h3 class="mb-0 fw-bold">{{ $totalLivros }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3" style="background-color: #FFE9E1;">
                    <h6 class="text-uppercase small mb-1">Cópias Disponíveis</h6>
                    <h3 class="mb-0 fw-bold">{{ $totalDisponiveis }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3" style="background-color: #FFE9E1;">
                    <h6 class="text-uppercase small mb-1">Cópias Emprestadas</h6>
                    <h3 class="mb-0 fw-bold">{{ $totalEmprestados}}</h3>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-3">
            <!-- Coluna 1: Empréstimos por Categoria -->
            <div class="col-lg-6">
                <div class="card border-0 shadow h-100">
                    <div class="card-header bg-white fw-bold py-3">
                        Empréstimos por Categoria
                    </div>
                    <div class="card-body">
                        @forelse($categorias as $categoria)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-medium">{{ $categoria['nome'] }}</span>
                                    <span>
                                        <span class="badge bg-light text-dark border">{{ $categoria['total'] }}</span>
                                        <strong class="ms-1">{{ $categoria['porcentagem'] }}%</strong>
                                    </span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-primary" role="progressbar"
                                        style="width: {{ $categoria['porcentagem'] }}%;"
                                        aria-valuenow="{{ $categoria['porcentagem'] }}" aria-valuemin="0"
                                        aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center my-4">Nenhuma categoria cadastrada.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Coluna 2: Empréstimos por Livro (Barras de Progresso) -->
            <div class="col-lg-6">
                <div class="card border-0 shadow h-100">
                    <div class="card-header bg-white fw-bold py-3">
                        Participação por Livro (%)
                    </div>
                    <div class="card-body">
                        @forelse($livros as $livro)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div>
                                        <span class="fw-medium">{{ $livro['titulo'] }}</span>
                                        <small class="text-muted d-block">{{ $livro['categoria'] }}</small>
                                    </div>
                                    <span class="text-nowrap">
                                        <span class="badge bg-info text-dark">{{ $livro['total'] }}</span>
                                        <strong class="ms-1">{{ $livro['porcentagem'] }}%</strong>
                                    </span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-success" role="progressbar"
                                        style="width: {{ $livro['porcentagem'] }}%;"
                                        aria-valuenow="{{ $livro['porcentagem'] }}" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center my-4">Nenhum livro cadastrado.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela Detalhada por Livro -->
        <div class="card border-0 shadow mt-4">
            <div class="card-header bg-white fw-bold py-3">
                Detalhamento Numérico por Livro
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Livro</th>
                                <th>Autor</th>
                                <th>Categoria</th>
                                <th>Empréstimos</th>
                                <th>Porcentagem</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($livros as $livro)
                                <tr>
                                    <td>{{ $livro['titulo'] }}</td>
                                    <td>{{ $livro['autor'] }}</td>
                                    <td><span class="badge bg-secondary">{{ $livro['categoria'] }}</span></td>
                                    <td><strong>{{ $livro['total'] }}</strong></td>
                                    <td>{{ $livro['porcentagem'] }}%</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Nenhum dado disponível.</td>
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