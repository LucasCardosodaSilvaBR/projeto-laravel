<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leitor;

class LeitorController extends Controller
{
    public function index()
    {
        $leitores = Leitor::all();
        return view('leitores.index', compact('leitores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'telefone' => 'nullable|string|max:20|unique:leitores,telefone',
            'email' => 'nullable|email|max:255|unique:leitores,email',
            'cpf' => 'nullable|string|max:14|unique:leitores,cpf',
            'data_nascimento' => 'nullable|date',
        ]);

        Leitor::create($request->all());
        return redirect()->back()->with('success', 'Leitor cadastrado com sucesso!');
    }
}
