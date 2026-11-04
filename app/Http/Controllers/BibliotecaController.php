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
        return view('biblioteca.index', compact('livros', 'autores', 'leitores', 'categorias'));
    }

    // Salvar novo livro
    public function salvarLivro(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'autor_id' => 'required|exists:autores,id',
            'categoria_id' => 'required|exists:categorias,id',
            'ano_publicacao' => 'required|integer',
        ]);

        Livro::create($request->all());
        return redirect()->back()->with('sucesso', 'Livro cadastrado com sucesso!');
    }

    // Salvar novo autor de forma rápida
    public function salvarAutor(Request $request)
    {
        $request->validate(['nome' => 'required|string|max:255']);
        Autor::create($request->all());
        return redirect()->back()->with('sucesso', 'Autor cadastrado!');
    }

    // Pegar livro emprestado
    public function emprestar(Request $request, $id)
    {
        $request->validate(['leitor_id' => 'required|exists:leitores,id']);
        
        $livro = Livro::findOrFail($id);
        
        if (!$livro->disponivel) {
            return redirect()->back()->with('erro', 'Este livro já está emprestado.');
        }

        Emprestimo::create([
            'livro_id' => $livro->id,
            'leitor_id' => $request->leitor_id,
            'data_emprestimo' => now(),
        ]);

        $livro->update(['disponivel' => false]);

        return redirect()->back()->with('sucesso', 'Livro emprestado com sucesso!');
    }

    // Devolver livro
    public function devolver($id)
    {
        $livro = Livro::findOrFail($id);
        
        $emprestimo = Emprestimo::where('livro_id', $id)->whereNull('data_devolucao')->first();
        if ($emprestimo) {
            $emprestimo->update(['data_devolucao' => now()]);
        }

        $livro->update(['disponivel' => true]);

        return redirect()->back()->with('sucesso', 'Livro devolvido com sucesso!');
    }
}

