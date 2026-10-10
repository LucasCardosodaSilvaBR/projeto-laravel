<?php

use App\Http\Controllers\BibliotecaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BibliotecaController::class, 'index'])->name('biblioteca.index');
Route::post('/autor', [BibliotecaController::class, 'salvarAutor'])->name('autor.salvar');
Route::post('/livro', [BibliotecaController::class, 'salvarLivro'])->name('livro.salvar');
Route::post('/livro/{id}/emprestar', [BibliotecaController::class, 'emprestar'])->name('livro.emprestar');
Route::post('/livro/{id}/devolver', [BibliotecaController::class, 'devolver'])->name('livro.devolver');

