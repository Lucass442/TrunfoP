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
        Schema::create('pokemons', function (Blueprint $table) {
            $table->id(); // Coluna de ID auto-incremento
            $table->string('nome'); // Campo para o nome do Pokémon (texto)
            $table->integer('hp'); // Campo para os pontos de vida (inteiro)
            $table->integer('ataque'); // Campo para o poder de ataque (inteiro)
            $table->integer('defesa'); // Campo para o poder de defesa (inteiro)
            $table->timestamps(); // Colunas created_at e updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pokemons');
    }
};