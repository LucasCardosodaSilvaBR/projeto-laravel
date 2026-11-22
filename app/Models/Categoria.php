<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $fillable = ['nome'];

    public function livros(){
        return $this->hasMany(Livro::class);
    }

    public function emprestimos(){
        return $this->hasManyThrough(Emprestimo::class, Livro::class);
    }
}
