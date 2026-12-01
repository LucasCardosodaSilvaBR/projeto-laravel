<!-- resources/views/biblioteca/index.blade.php -->
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Biblioteca</title>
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

    <div class="container bg-white p-4 rounded shadow-sm mt-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <!-- Botão para acionar a Navbar vertical -->
            <button class="btn btn-dark mb-3" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
                <strong>Menu</strong>
            </button>
            <div class="d-flex align-items-center gap-3">
                @auth
                    <span class="text-muted"><img src="{{ asset('images/icone-usuario.png') }}" alt="Ícone de Usuário"
                            class="img-fluid" style="max-width: 50px;"> Olá, {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Sair</button>
                    </form>
                @else
                    <form action="{{ route('login') }}">
                        <button type="submit" class="btn btn-success fw-bold">Entrar</button>
                    </form>
                @endauth
            </div>

        </div>

        @guest
            <div class="alert alert-info">
                Modo <strong>visitante</strong> (somente leitura). Faça login para cadastrar, emprestar, devolver ou
                alterar
                dados.
            </div>
        @endguest



        <h1 class="mb-4">📚 Painel da Biblioteca</h1>

        <!-- Mensagens de Feedback -->
        @if(session('sucesso'))
            <div class="alert alert-success">{{ session('sucesso') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('erro'))
            <div class="alert alert-danger">{{ session('erro') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <!-- Cartões de Estatísticas -->
         @auth
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card p-3 border-0 shadow" style="background-color: #FFE9E1;">
                    <h4 align='center'>Total de Livros</h5>
                        <p class="display-6 fw-bold" align='center'>{{ $totalLivros }}</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 border-0 shadow" style="background-color: #FFE9E1;">
                    <h4 align='center'>Cópias Disponíveis</h5>
                        <p class="display-6 fw-bold" align='center'">{{ $totalDisponiveis }}</p>
                </div>
            </div>
            <div class=" col-md-3">
                        <div class="card p-3 border-0 shadow" style="background-color: #FFE9E1;">
                            <h4 align='center'>Empréstimos Ativos</h5>
                                <p class="display-6 fw-bold" align='center'">{{ $totalEmprestados }}</p>
                </div>
            </div>
            <div class=" col-md-3">
                                <div class="card p-3 border-0 shadow me-4" style="background-color: #FFE9E1;">
                                    <h4 align='center'>Total de Leitores</h5>
                                        <p class="display-6 fw-bold" align='center'">{{ $totalLeitores }}</p>
                </div>
            </div>
            @endauth
            @auth
                <div class=" row g-4 mb-5">
                                            <!-- Formulário de Autor -->
                                        <div class="col-md-6">
                                            <div class="card p-3 border-0 shadow">
                                                <div class="card-header bg-white">
                                                    <h4>Cadastrar Autor</h4>
                                                </div>
                                                <div class="card-body">
                                                    <form action="{{ route('autor.salvar') }}" method="POST">
                                                        @csrf
                                                        <div class="mt-3">
                                                            <label for="titulo" class="form-label fw-bold">Nome do
                                                                Autor:</label>
                                                            <input type="text" name="nome"
                                                                class="form-control @error('nome') is-invalid @enderror"
                                                                value="{{ old('nome') }}"
                                                                placeholder="Ex: Machado de Assis" required>
                                                            @error('nome')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <button type="submit"
                                                            class="btn btn-success w-100 fw-bold mt-3">Adicionar</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Formulário de Livro -->
                                        <div class="col-md-6">
                                            <div class="card p-3 border-0 shadow">
                                                <div class="card-header bg-white">
                                                    <h4>Cadastrar Novo Livro</h4>
                                                </div>
                                                <div class="card-body">

                                                    <form action="{{ route('livro.salvar') }}" method="POST">
                                                        @csrf
                                                        <div class="row">
                                                            <div class="w-100 mt-4">
                                                                <label for="titulo" class="form-label fw-bold">Título do
                                                                    Livro:</label>
                                                                <input type="text" name="titulo" id="titulo"
                                                                    class="form-control"
                                                                    placeholder="Ex: Memórias Póstumas de Brás Cubas"
                                                                    style="width:80%" required>
                                                            </div>
                                                            <div class="w-100 mt-2">
                                                                <label for="autor"
                                                                    class="form-label fw-bold">Autor:</label>
                                                                <select name="autor_id" id="autor" class="form-select"
                                                                    style="width:50%" required>
                                                                    <option value="">Selecione o Autor</option>
                                                                    @foreach($autores as $autor)
                                                                        <option value="{{ $autor->id }}">{{ $autor->nome }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="w-100 mt-2">
                                                                <label for="categoria"
                                                                    class="form-label fw-bold">Categoria:</label>
                                                                <select name="categoria_id" id="categoria"
                                                                    class="form-select" style="width:50%" required>
                                                                    <option value="">Selecione a Categoria</option>
                                                                    @foreach($categorias as $categoria)
                                                                        <option value="{{ $categoria->id }}">
                                                                            {{ $categoria->nome }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="w-100 mt-2">
                                                                <label for="ano" class="form-label fw-bold">Ano:</label>
                                                                <input type="number" id="ano" min="0"
                                                                    name="ano_publicacao" class="form-control w-25"
                                                                    placeholder="Ex: {{ now()->year }}" required>
                                                            </div>
                                                            <div class="w-100 mt-2">
                                                                <label for="qtd" class="form-label fw-bold">Quantidade
                                                                    de
                                                                    Cópias:</label>
                                                                <input type="number" id="qtd" min="1" name="quantidade"
                                                                    class="form-control" style="width:15%" required>

                                                            </div>

                                                            <div class="col-12 mt-4 text-center">
                                                                <button type="submit"
                                                                    class="btn btn-success w-75 fw-bold">Cadastrar
                                                                    Livro</button>
                                                            </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>



                                </div>
            @endauth

                                <!-- Lista de Livros -->
                                <div class="card border-0 shadow mt-6 p-3 align-middle">
                                    <div class="card-header bg-white fw-bold">
                                        <h3>Livros no Acervo</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover align-middle mt-4">
                                                <thead>
                                                    <tr>
                                                        <th class="bg-info">Título</th>
                                                        <th class="bg-info">Autor</th>
                                                        <th class="bg-info">Categoria</th>
                                                        <th class="bg-info">Ano</th>
                                                        <th class="bg-info">Quantidade Disponível</th>
                                                        <th class="bg-info">Status</th>
                                                        @auth
                                                            <th class="bg-info">Ações</th>
                                                        @endauth

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($livros as $livro)
                                                                    <tr>
                                                                        <td><strong>{{ $livro->titulo }}</strong></td>
                                                                        <td>{{ $livro->autor->nome }}</td>
                                                                        <td><span
                                                                                class="badge bg-secondary">{{ $livro->categoria->nome ?? 'Sem Categoria' }}</span>
                                                                        </td>
                                                                        <td>{{ $livro->ano_publicacao }}</td>
                                                                        <td>{{ $livro->quantidade_disponivel }} de
                                                                            {{ $livro->quantidade_total }}
                                                                            @auth
                                                                                <form
                                                                                    action="{{ route('livro.adicionar-copias', $livro->id) }}"
                                                                                    method="POST"
                                                                                    class="d-flex align-items-center gap-1 mt-2">
                                                                                    @csrf
                                                                                    <input type="number" name="quantidade"
                                                                                        class="form-control form-control-sm text-center"
                                                                                        value="1" min="1" style="width: 60px;" required
                                                                                        title="Quantidade a adicionar">
                                                                                    <button type="submit"
                                                                                        class="btn btn-sm btn-outline-primary text-nowrap"
                                                                                        title="Adicionar Cópias">+ Cópias</button>
                                                                                </form>
                                                                            @endauth
                                                                        </td>
                                                                        <td>
                                                                            <span
                                                                                class="badge {{ $livro->quantidade_disponivel > 0 ? 'bg-success' : 'bg-danger' }}">
                                                                                {{ $livro->quantidade_disponivel > 0 ? 'Disponível' : 'Esgotado' }}
                                                                            </span>


                                                                        </td>
                                                                        @auth
                                                                                            <td>
                                                                                                @if($livro->quantidade_disponivel > 0)

                                                                                                    <form action="{{ route('livro.emprestar', $livro->id) }}"
                                                                                                        method="POST" class="d-flex gap-2">
                                                                                                        @csrf
                                                                                                        <select name="leitor_id"
                                                                                                            class="form-select form-select-sm" required>
                                                                                                            <option value="">Selecione o Leitor a emprestar
                                                                                                            </option>
                                                                                                            @foreach($leitores as $leitor)
                                                                                                                <option value="{{ $leitor->id }}">
                                                                                                                    {{ $leitor->nome }}
                                                                                                                </option>
                                                                                                            @endforeach
                                                                                                        </select>
                                                                                                        <button type="submit"
                                                                                                            class="btn btn-sm btn-outline-warning text-nowrap">Emprestar</button>
                                                                                                    </form>

                                                                                                @else
                                                                                                    <span class="text-muted">Sem cópias disponíveis.</span>
                                                                                                @endif
                                                                                                @if($livro->quantidade_disponivel < $livro->quantidade_total)

                                                                                                                        <form action="{{ route('livro.devolver', $livro->id) }}"
                                                                                                                            method="POST" class="d-flex gap-2 mt-2">
                                                                                                                            @csrf
                                                                                                                            <select name="leitor_id"
                                                                                                                                class="form-select form-select-sm" required>
                                                                                                                                <option value="">Selecione o Leitor a devolver
                                                                                                                                </option>
                                                                                                                                @foreach($leitores as $leitor)
                                                                                                                                    <option value="{{ $leitor->id }}">
                                                                                                                                        {{ $leitor->nome }}
                                                                                                                                    </option>
                                                                                                                                @endforeach
                                                                                                                            </select>
                                                                                                                            <button type="submit"
                                                                                                                                class="btn btn-sm btn-outline-success text-nowrap">Devolver</button>
                                                                                                                        </form>
                                                                                                    </div>


                                                                                                @else
                                                                                <span class="text-muted">Todos as cópias deste livro estão
                                                                                    disponíveis.</span>
                                                                            @endif
                                                                            </td>
                                                                        @endauth
                                                        </tr>
                                                    @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">Nenhum livro
                                                    cadastrado no
                                                    sistema.</td>
                                            </tr>
                                        @endforelse
                                        </tbody>
                                        </table>
                                    </div>
                                </div>
                        </div>
                </div>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
                    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
                    crossorigin="anonymous"></script>
</body>

</html>