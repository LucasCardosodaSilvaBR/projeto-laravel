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
        Schema::create('leitores', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('telefone')->unique()->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('cpf')->unique()->nullable();
            $table->string('data_nascimento')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leitores');
    }
};
