<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Emprestimo;
use App\Models\Livro;


class EstatisticaController extends Controller{

public function index()
{
    $totalEmprestimos = Emprestimo::count();
    $totalDisponiveis = Livro::sum('quantidade_disponivel');
    $totalLivros = Livro::sum('quantidade_total');
    $totalEmprestados = Livro::sum('quantidade_total') - $totalDisponiveis;

    // 1. Empréstimos por Livro (com contagem via withCount)
    $livros = Livro::with(['autor', 'categoria'])
        ->withCount('emprestimos')
        ->orderByDesc('emprestimos_count')
        ->get()
        ->map(function ($livro) use ($totalEmprestimos) {
            $porcentagem = $totalEmprestimos > 0
                ? ($livro->emprestimos_count / $totalEmprestimos) * 100
                : 0;

            return [
                'titulo' => $livro->titulo,
                'autor' => $livro->autor->nome ?? 'Autor não informado',
                'categoria' => $livro->categoria->nome ?? 'Sem Categoria',
                'total' => $livro->emprestimos_count,
                'porcentagem' => round($porcentagem, 1),
            ];
        });

    // 2. Empréstimos por Categoria (somando os empréstimos dos livros pertencentes a cada categoria)
    $categorias = Categoria::withCount('emprestimos')
        ->orderByDesc('emprestimos_count')
        ->get()
        ->map(function ($categoria) use ($totalEmprestimos) {
            $porcentagem = $totalEmprestimos > 0
                ? ($categoria->emprestimos_count / $totalEmprestimos) * 100
                : 0;

            return [
                'nome' => $categoria->nome,
                'total' => $categoria->emprestimos_count,
                'porcentagem' => round($porcentagem, 1),
            ];
        });

    // Caso existam livros sem categoria vinculada com empréstimos
    $emprestimosSemCategoria = Emprestimo::whereHas('livro', function ($query) {
        $query->whereNull('categoria_id');
    })->count();

    if ($emprestimosSemCategoria > 0) {
        $porcentagemSemCategoria = $totalEmprestimos > 0
            ? ($emprestimosSemCategoria / $totalEmprestimos) * 100
            : 0;

        $categorias->push([
            'nome' => 'Sem Categoria',
            'total' => $emprestimosSemCategoria,
            'porcentagem' => round($porcentagemSemCategoria, 1),
        ]);
    }
    return view('estatisticas.index', compact(
        'totalEmprestimos',
        'livros',
        'categorias',
        'totalLivros',
        'totalEmprestados',
        'totalDisponiveis'
    ));
}
}
