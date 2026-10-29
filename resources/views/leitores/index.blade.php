<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leitores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-secondary p-4">
    <div class="container bg-white p-4 rounded shadow-sm">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h1 class="mb-0">👥 Painel de Leitores</h1>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted">Olá, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Sair</button>
                </form>
            </div>
        </div>

        <!-- Mensagens de Feedback -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-4 mb-5">
            <!-- Formulário de Leitor -->
            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Cadastrar Leitor</h5>
                    <form action="{{ route('leitores.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="nome" class="form-control" placeholder="Nome do Leitor" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="telefone" class="form-control" placeholder="Telefone" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="E-Mail" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="cpf" class="form-control" placeholder="CPF" required>
                        </div>
                        <div class="mb-3">
                            <input type="date" name="data_nascimento" class="form-control" placeholder="Data" required>
                        </div>
                        

                        <button type="submit" class="btn btn-primary w-100">Adicionar</button>
                    </form>
                </div>
            </div>

            <!-- Lista de Leitores -->
            <div class="col-md-8">
                <div class="card p-3">
                    <h5>Lista de Leitores</h5>
                    @if($leitores->isEmpty())
                        <p>Nenhum leitor cadastrado.</p>
                    @else
                        <table class="table table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Telefone</th>
                                    <th>E-Mail</th>
                                    <th>CPF</th>
                                    <th>Data de Nascimento</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($leitores as $leitor)
                                    <tr>
                                        <td>{{ $leitor->nome }}</td>
                                        <td>{{ $leitor->telefone }}</td>
                                        <td>{{ $leitor->email }}</td>
                                        <td>{{ $leitor->cpf }}</td>
                                        <td>{{ $leitor->data_nascimento ? \Carbon\Carbon::parse($leitor->data_nascimento)->format('d/m/Y') : 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>