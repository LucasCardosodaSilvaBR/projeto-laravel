<!-- resources/views/biblioteca/index.blade.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-danger p-4">
    <div class="container bg-white p-4 rounded shadow-sm">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h1 class="mb-0">📚 Painel da Biblioteca</h1>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted">Olá, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Sair</button>
                </form>
            </div>
        </div>

        <!-- Mensagens de Feedback -->
        @if(session('sucesso'))
            <div class="alert alert-success">{{ session('sucesso') }}</div>
        @endif
        @if(session('erro'))
            <div class="alert alert-danger">{{ session('erro') }}</div>
        @endif

        <div class="row g-4 mb-5">
            <!-- Formulário de Autor -->
            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Cadastrar Autor</h5>
                    <form action="{{ route('autor.salvar') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="nome" class="form-control" placeholder="Nome do Autor" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Adicionar</button>
                    </form>
                </div>
            </div>

            <!-- Formulário de Livro -->
            <div class="col-md-8">
                <div class="card p-3">
                    <h5>Cadastrar Novo Livro</h5>
                    <form action="{{ route('livro.salvar') }}" method="POST" class="row g-2">
                        @csrf
                        <div class="col-md-5">
                            <input type="text" name="titulo" class="form-control" placeholder="Título do Livro" required>
                        </div>
                        <div class="col-md-4">
                            <select name="autor_id" class="form-select" required>
                                <option value="">Selecione o Autor</option>
                                @foreach($autores as $autor)
                                    <option value="{{ $autor->id }}">{{ $autor->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" min="0" name="ano_publicacao" class="form-control" placeholder="Ano" required>
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-success w-100">Cadastrar Livro</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Lista de Livros -->
        <h3>Livros no Acervo</h3>
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th class="bg-info">Título</th>
                    <th class="bg-info">Autor</th>
                    <th class="bg-info">Ano</th>
                    <th class="bg-info">Status</th>
                    <th class="bg-info">Ações</th>
                    
                </tr>
            </thead>
            <tbody>
                @forelse($livros as $livro)
                <tr>
                    <td><strong>{{ $livro->titulo }}</strong></td>
                    <td>{{ $livro->autor->nome }}</td>
                    <td>{{ $livro->ano_publicacao }}</td>
                    <td>
                        <span class="badge {{ $livro->disponivel ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $livro->disponivel ? 'Disponível' : 'Emprestado' }}
                        </span>
                    </td>
                    <td>
                        @if($livro->disponivel)
                            <form action="{{ route('livro.emprestar', $livro->id) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <select name="leitor_id" class="form-control form-control-sm" required>
                                    <option value="">Selecione o Leitor</option>
                                    @foreach($leitores as $leitor)
                                        <option value="{{ $leitor->id }}">{{ $leitor->nome }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-warning text-nowrap">Emprestar</button>
                            </form>
                        @else
                            <form action="{{ route('livro.devolver', $livro->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success">Marcar como Devolvido</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Nenhum livro cadastrado no sistema.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
