<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

use Illuminate\Http\Request;


class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::all();
        return view('categorias.index', compact('categorias'));
    }

    public function store(Request $request){
        $request->validate([
            'nome' => 'required|string|max:255|regex:/^[a-zA-Z]+$/|unique:categorias,nome',
        ], [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.string' => 'O campo nome deve ser uma string.',
            'nome.max' => 'O campo nome não pode ter mais de 255 caracteres.',
            'nome.unique' => 'O nome da categoria já existe.',
            'nome.regex' => 'Digite apenas letras para registrar a Categoria.'
        ]);

        Categoria::create($request->all());
        return redirect()->back()->with('sucesso', 'Categoria criada com sucesso!');
    }
}
