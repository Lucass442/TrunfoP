<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pokemon; // Importe a model Pokemon

class PokemonController extends Controller
{
    /**
     * Mostra o formulário para criar um novo Pokémon.
     */
    public function create()
    {
        // Apenas retorna a view que criamos
        return view('pokemons.create');
    }

    /**
     * Salva um novo Pokémon no banco de dados.
     */
    public function store(Request $request)
    {
        // Validando os dados que chegaram do formulário
        $request->validate([
            'nome'   => ['required', 'max:255'],
            'hp'     => ['required', 'integer', 'min:1'],
            'ataque' => ['required', 'integer', 'min:0'],
            'defesa' => ['required', 'integer', 'min:0'],
        ]);

        // Criando um objeto do tipo da classe Pokemon
        $pokemon = new Pokemon();

        // Atribuindo os dados que vieram do formulário
        $pokemon->nome   = $request->nome;
        $pokemon->hp     = $request->hp;
        $pokemon->ataque = $request->ataque;
        $pokemon->defesa = $request->defesa;

        // Salvando no banco de dados
        $pokemon->save();

        // Voltando para o formulário (com uma mensagem de sucesso opcional)
        return redirect()->back()->with('success', 'Pokémon cadastrado com sucesso!');
    }
}