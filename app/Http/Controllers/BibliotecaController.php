<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use App\Models\Autor;
use App\Models\Emprestimo;
use App\Models\Leitor;
use App\Models\Categoria;
use Illuminate\Http\Request;

class BibliotecaController extends Controller
{
    // Listar livros
    public function index()
    {
        $livros = Livro::with('autor')->get();
        $autores = Autor::all();
        $leitores = Leitor::all();
        $categorias = Categoria::all();

        // Dashboard com Estatísticas
        $totalLivros = Livro::sum('quantidade_total');
        $totalDisponiveis = Livro::sum('quantidade_disponivel');
        $totalEmprestados = Livro::sum('quantidade_total') - $totalDisponiveis;
        $totalLeitores = Leitor::count();

        return view('biblioteca.index', compact('livros', 'autores', 'leitores', 'categorias', 'totalLivros', 'totalDisponiveis', 'totalEmprestados', 'totalLeitores'));
    }

    // Salvar novo livro
    public function salvarLivro(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'autor_id' => 'required|exists:autores,id',
            'categoria_id' => 'required|exists:categorias,id',
            'ano_publicacao' => 'required|integer',
            'quantidade' => 'required|integer|min:1',
        ]);

       Livro::create([
            'titulo' => $request->titulo,
            'autor_id' => $request->autor_id,
            'categoria_id' => $request->categoria_id,
            'ano_publicacao' => $request->ano_publicacao,
            'quantidade_total' => $request->quantidade,
            'quantidade_disponivel' => $request->quantidade,
        ]);
        return redirect()->back()->with('sucesso', 'Livro cadastrado com sucesso!');
    }

    // Salvar novo autor de forma rápida
    public function salvarAutor(Request $request)
    {
        $request->validate(['nome' => 'required|string|max:255|regex:/^[\p{L}\s]+$/u'], [
            'nome.regex'=> 'Digite apenas letras para registrar o nome do Autor.'
        ]);
        Autor::create($request->all());
       
        return redirect()->back()->with('sucesso', 'Autor cadastrado!');
    }

    // Pegar livro emprestado
    public function emprestar(Request $request, $id)
    {
        $request->validate(['leitor_id' => 'required|exists:leitores,id']);
        
        $livro = Livro::findOrFail($id);
        
       if ($livro->quantidade_disponivel <= 0) {
            return redirect()->back()->with('erro', 'Não há cópias disponíveis para empréstimo deste livro.');
        }

        Emprestimo::create([
            'livro_id' => $livro->id,
            'leitor_id' => $request->leitor_id,
            'data_emprestimo' => now(),
        ]);

        $livro->decrement('quantidade_disponivel');

        return redirect()->back()->with('sucesso', 'Livro emprestado com sucesso!');
    }

    // Devolver livro
    public function devolver(Request $request, $id)
    {
    $request->validate(['leitor_id' => 'required|exists:leitores,id']);    
    
    $livro = Livro::findOrFail($id);
        
        $emprestimo = Emprestimo::where('livro_id', $id)
        ->where('leitor_id', $request->leitor_id)
        ->whereNull('data_devolucao')->first();
        if (!$emprestimo) {
            return redirect()->back()->with('erro', 'Este livro não está emprestado para este leitor.');
        }

        $emprestimo->update(['data_devolucao' => now()]);

        $livro->increment('quantidade_disponivel');

        return redirect()->back()->with('sucesso', 'Livro devolvido com sucesso!');
    }

    public function adicionarCopias(Request $request, $id)
{
    $request->validate([
        'quantidade' => 'required|integer|min:1',
    ], [
        'quantidade.required' => 'Informe a quantidade de cópias a adicionar.',
        'quantidade.min' => 'A quantidade deve ser de pelo menos 1.',
    ]);

    $livro = Livro::findOrFail($id);

    // Incrementa tanto o total quanto o disponível no stock
    $livro->increment('quantidade_total', $request->quantidade);
    $livro->increment('quantidade_disponivel', $request->quantidade);

    return redirect()->back()->with('sucesso', "Adicionadas {$request->quantidade} novas cópias ao livro '{$livro->titulo}' com sucesso!");
}
}

