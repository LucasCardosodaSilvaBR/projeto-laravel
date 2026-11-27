<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico do Leitor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body class="bg-secondary p-4">

    <!-- window.history.back() é uma função JavaScript que permite ao usuário voltar para a página anterior no 
 histórico de navegação do navegador. Quando o botão "Voltar" é clicado, ele aciona essa função, 
 levando o usuário de volta à página que estava visitando antes de acessar a página atual. -->

    <button class="btn btn-primary fw-bold" onclick="window.history.back()">Voltar</button>
    <h1 class="mt-4 text-black">Histórico do Leitor: {{ $leitor->nome }}</h1>
    <table class="table table-striped table-bordered mt-4">
        <thead class="table-dark">
            <tr>
                <th>Livro</th>
                <th>Data de Empréstimo</th>
                <th>Data de Devolução Prevista</th>
                <th>Data de Devolução Real</th>
                <th>Situação</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($leitor->emprestimos as $emprestimo)
                <tr>
                    <td>{{ $emprestimo->livro->titulo }}</td>
                    <td>{{ $emprestimo->data_emprestimo ? \Carbon\Carbon::parse($emprestimo->data_emprestimo)->format('d/m/Y || H:i') : 'N/A' }}
                    </td>
                    <td>{{ $emprestimo->data_emprestimo ? \Carbon\Carbon::parse($emprestimo->data_emprestimo)->addDays(14)->format('d/m/Y || H:i') : 'N/A' }}
                    </td>
                    <td>{{ $emprestimo->data_devolucao ? \Carbon\Carbon::parse($emprestimo->data_devolucao)->format('d/m/Y || H:i') : 'N/A' }}
                    </td>

                    <td>
                        @if(!$emprestimo->data_devolucao)
                            Em Aberto
                        @elseif (\Carbon\Carbon::parse($emprestimo->data_devolucao)->lessThanOrEqualTo(\Carbon\Carbon::parse($emprestimo->data_emprestimo)->addDays(14)))
                            Devolvido
                        @elseif(\Carbon\Carbon::parse($emprestimo->data_devolucao)->greaterThan(\Carbon\Carbon::parse($emprestimo->data_emprestimo)->addDays(14)))
                            Devolvido com atraso
                        
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Nenhum empréstimo encontrado para este leitor.</td>
                </tr>
            @endforelse
        </tbody>

        <!-- \Carbon\Carbon::parse($emprestimo->data_emprestimo)->format('d/m/Y || H:i') é uma expressão que utiliza a 
         biblioteca Carbon do PHP para manipulação de datas.
        Aqui está o que cada parte faz:
        - \Carbon\Carbon::parse(): Converte a string da data em um objeto Carbon.
        - ->format('d/m/Y || H:i'): Formata a data no formato dia/mês/ano || hora:minuto.
        -->
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
        crossorigin="anonymous"></script>
</body>

</html>