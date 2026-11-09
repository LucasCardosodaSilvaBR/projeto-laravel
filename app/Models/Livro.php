<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livro extends Model
{
    protected $fillable = ['autor_id', 'categoria_id', 'titulo', 'ano_publicacao', 'quantidade_total', 'quantidade_disponivel'];

    public function autor()
    {
        return $this->belongsTo(Autor::class);
    }

    public function emprestimos()
    {
        return $this->hasMany(Emprestimo::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}
