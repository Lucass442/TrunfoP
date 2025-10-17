<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Novo Pokémon</title>
    {{-- Simples estilização para o formulário --}}
    <style>
        body { font-family: sans-serif; margin: 2em; }
        .form-group { margin-bottom: 1em; }
        label { display: block; margin-bottom: 0.5em; }
        input { width: 100%; padding: 0.5em; box-sizing: border-box; }
        button { padding: 0.7em 1.5em; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Cadastrar Novo Pokémon</h1>

    {{-- Formulário para enviar os dados via POST --}}
    <form action="/pokemons" method="POST">
        @csrf  {{-- Diretiva do Blade para proteção contra CSRF --}}

        <div class="form-group">
            <label for="nome">Nome do Pokémon:</label>
            <input type="text" id="nome" name="nome" required>
        </div>

        <div class="form-group">
            <label for="hp">Pontos de Vida (HP):</label>
            <input type="number" id="hp" name="hp" required>
        </div>

        <div class="form-group">
            <label for="ataque">Ataque:</label>
            <input type="number" id="ataque" name="ataque" required>
        </div>

        <div class="form-group">
            <label for="defesa">Defesa:</label>
            <input type="number" id="defesa" name="defesa" required>
        </div>

        <button type="submit">Salvar Pokémon</button>
    </form>
</body>
</html>