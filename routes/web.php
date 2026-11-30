<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BibliotecaController;
use App\Http\Controllers\LeitorController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\EstatisticaController;

use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'createLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/cadastro', [AuthController::class, 'createRegistration'])->name('register');
    Route::post('/cadastro', [AuthController::class, 'register'])->name('register.store');
});

    Route::get('/', [BibliotecaController::class, 'index'])->name('biblioteca.index');
    Route::get('/leitores', [LeitorController::class, 'index'])->name('leitores.index');
    Route::get('/estatisticas', [EstatisticaController::class, 'index'])->name('estatisticas.index');
    Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/autor', [BibliotecaController::class, 'salvarAutor'])->name('autor.salvar');
    Route::post('/livro', [BibliotecaController::class, 'salvarLivro'])->name('livro.salvar');
    Route::post('/livro/{id}/adicionar-copias', [BibliotecaController::class, 'adicionarCopias'])->name('livro.adicionar-copias');
    Route::post('/livro/{id}/emprestar', [BibliotecaController::class, 'emprestar'])->name('livro.emprestar');
    Route::post('/livro/{id}/devolver', [BibliotecaController::class, 'devolver'])->name('livro.devolver');
    Route::post('/leitores', [LeitorController::class, 'store'])->name('leitores.store');
    Route::get('/leitores/{id}/historico', [LeitorController::class, 'historico'])->name('leitores.historico');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');

});
