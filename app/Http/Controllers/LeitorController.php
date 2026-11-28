<?php

namespace App\Http\Controllers;

use App\Models\Leitor;
use Illuminate\Http\Request;
use App\Rules\ValidarCpf;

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
            'telefone' => ['required', 'string', 'regex:/^\(\d{2}\)\s\d{4,5}-\d{4}$/', 'max:20', 'unique:leitores,telefone',],
            'email' => ['required', 'email', 'max:255', 'unique:leitores,email',],
            'cpf' => ['required', 'string', 'regex:/^\d{3}\.\d{3}\.\d{3}-\d{2}$/', 'max:14', 'unique:leitores,cpf', new ValidarCpf(),],
            'data_nascimento' => ['required', 'date', 'before_or_equal:today',],
        
            ], [
            'data_nascimento.before_or_equal' => 'A data não pode ser maior que hoje.',
            'cpf.regex' => 'Informe um CPF válido no formato 000.000.000-00.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'telefone.regex' => 'Informe um telefone válido no formato (00) 00000-0000.',
            'telefone.unique' => 'Este telefone já está cadastrado.'
        ]);

        Leitor::create($request->all());

        return redirect()->back()->with('success', 'Leitor cadastrado com sucesso.');
    }

    public function historico(int $id)
    {
        $leitor = Leitor::with('emprestimos.livro')->findOrFail($id);

        return view('leitores.historico', compact('leitor'));
    }
}
