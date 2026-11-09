<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('livros', function (Blueprint $table) {
        $table->id();
        $table->foreignId('autor_id')->constrained('autores')->onDelete('cascade');
        $table->foreignId('categoria_id')->constrained('categorias')->onDelete('set null');
        $table->string('titulo');
        $table->integer('ano_publicacao');
        $table->integer('quantidade_total')->default(1);
        $table->integer('quantidade_disponivel')->default(1);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livros');
    }
};
