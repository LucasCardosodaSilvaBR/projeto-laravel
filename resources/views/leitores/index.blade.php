<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leitores</title>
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

        <!-- Botão para acionar a Navbar vertical -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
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



        <h1 class="mb-4">👥 Painel de Leitores</h1>

        @auth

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
                    <div class="card p-3 border-0 shadow">
                        <div class="card-header bg-white">
                            <h4>Cadastrar Leitor</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('leitores.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="nome" class="fw-bold mb-1">Nome:</label>
                                    <input type="text" name="nome" id="nome" class="form-control" placeholder="Ex: Michael"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="fw-bold mb-1">Email:</label>
                                    <input type="email" name="email" id="email" class="form-control"
                                        placeholder="Ex: michael@gmail.com" required>
                                </div>
                                <div class="mb-3">
                                    <label for="telefone" class="fw-bold mb-1">Telefone:</label>
                                    <input type="text" name="telefone" id="telefone" value="{{ old('telefone') }}"
                                        class="form-control @error('telefone') is-invalid @enderror"
                                        placeholder="Ex: (00) 00000-0000" maxlength="15" inputmode="numeric"
                                        data-mask="telefone" required>
                                    @error('telefone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="cpf" class="fw-bold mb-1">CPF:</label>
                                    <input type="text" name="cpf" id="cpf" value="{{ old('cpf') }}"
                                        class="form-control @error('cpf') is-invalid @enderror"
                                        placeholder="Ex: XXX.XXX.XXX-XX" maxlength="14" inputmode="numeric" data-mask="cpf"
                                        required>
                                    @error('cpf')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="data_nascimento" class="fw-bold mb-1">Data de Nascimento:</label>
                                    <input type="date" name="data_nascimento" id="data_nascimento"
                                        class="form-control @error('data_nascimento') is-invalid @enderror"
                                        placeholder="Data" value="{{ old('data_nascimento') }}" required>
                                    @error('data_nascimento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>



                                <button type="submit" class="btn btn-success w-100 fw-bold mt-3">Adicionar</button>
                            </form>
                        </div>
                    </div>
                </div>
        @endauth

            <!-- Lista de Leitores -->
            @auth
                <div class="col-md-8">
            @endauth
                @guest
                    <div class="col-md-12">
                @endguest
                    <div class="card p-3 border-0 shadow">
                        <div class="card-header bg-white">
                            <h4>Lista de Leitores</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                @if($leitores->isEmpty())
                                    <p>Nenhum leitor cadastrado.</p>
                                @else
                                    <table class="table table-striped table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th class="bg-secondary text-white">Nome</th>
                                                <th class="bg-secondary text-white">Idade</th>
                                                @auth
                                                <th class="bg-secondary text-white">Telefone</th>
                                                @endauth
                                                <th class="bg-secondary text-white">E-Mail</th>
                                                @auth
                                                <th class="bg-secondary text-white">CPF</th>
                                                @endauth
                                                <th class="bg-secondary text-white">Data de Nascimento</th>
                                                @auth
                                                <th class="bg-secondary text-white">Histórico</th>
                                                @endauth
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($leitores as $leitor)
                                                <tr>
                                                    <td>{{ $leitor->nome }}</td>
                                                    <td>{{ $leitor->data_nascimento ? \Carbon\Carbon::parse($leitor->data_nascimento)->age : 'N/A' }}
                                                    </td>
                                                    @auth
                                                    <td>{{ $leitor->telefone }}</td>
                                                    @endauth
                                                    <td>{{ $leitor->email }}</td>
                                                    @auth
                                                    <td>{{ $leitor->cpf }}</td>
                                                    @endauth
                                                    <td>{{ $leitor->data_nascimento ? \Carbon\Carbon::parse($leitor->data_nascimento)->format('d/m/Y') : 'N/A' }}
                                                    </td>
                                                    @auth
                                                    <td>
                                                        <a href="{{ route('leitores.historico', $leitor->id) }}"
                                                            class="btn btn-info btn-sm"><strong>Ver Histórico</strong></a>
                                                    </td>
                                                    @endauth
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const mascaras = {
                    cpf: function (valor) {
                        return valor
                            .replace(/\D/g, '')
                            .slice(0, 11)
                            .replace(/(\d{3})(\d)/, '$1.$2')
                            .replace(/(\d{3})(\d)/, '$1.$2')
                            .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                    },
                    telefone: function (valor) {
                        const digitos = valor.replace(/\D/g, '').slice(0, 11);
                        if (digitos.length <= 10) {
                            return digitos
                                .replace(/(\d{2})(\d)/, '($1) $2')
                                .replace(/(\d{4})(\d{1,4})$/, '$1-$2');
                        }
                        return digitos
                            .replace(/(\d{2})(\d)/, '($1) $2')
                            .replace(/(\d{5})(\d{1,4})$/, '$1-$2');
                    }
                };

                document.querySelectorAll('input[data-mask]').forEach(function (input) {
                    const tipo = input.getAttribute('data-mask');
                    const aplicador = mascaras[tipo];
                    if (!aplicador) return;

                    if (input.value) {
                        input.value = aplicador(input.value);
                    }

                    input.addEventListener('input', function () {
                        this.value = aplicador(this.value);
                    });
                });
            });
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>
</body>

</html>