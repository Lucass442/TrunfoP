<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PokemonController; // Importe o controller

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Rota para exibir o formulário de criação de Pokémons
Route::get('/pokemons/criar', [PokemonController::class, 'create'])->name('pokemons.create');

// Rota para salvar os dados do novo Pokémon no banco de dados
Route::post('/pokemons', [PokemonController::class, 'store'])->name('pokemons.store');