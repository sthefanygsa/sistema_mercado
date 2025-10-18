<?php
include "conexao.php";

// Buscar pedidos e produtos do banco
try {
    $pedidos = $pdo->query("SELECT id_pedido, data_pedido FROM pedidos ORDER BY id_pedido DESC")->fetchAll(PDO::FETCH_ASSOC);
    $produtos = $pdo->query("SELECT id, descricao FROM produtos ORDER BY descricao ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar dados: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Itens do Pedido</title>
    <style>
        :root {
            --cor-principal: #5a189a;
            --cor-secundaria: #9d4edd;
            --cor-fundo: #f5f5f5;
            --cor-texto: #333333;
        }

        body.dark {
            --cor-fundo: #1e1e2f;
            --cor-texto: #e0e0e0;
            --cor-secundaria: #be95ff;
            --cor-principal: #9d4edd;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 20px auto;
            max-width: 900px;
            background: var(--cor-fundo);
            color: var(--cor-texto);
            transition: all 0.3s ease;
        }

        header h1 {
            text-align: center;
            color: var(--cor-principal);
            margin-bottom: 30px;
        }

        form {
            background: var(--cor-fundo);
            padding: 25px 35px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border: 2px solid var(--cor-principal);
        }

        body.dark form {
            background: #2b2b40;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        }

        form label {
            display: block;
            margin: 12px 0 5px;
            font-weight: bold;
        }

        form input[type="number"],
        form select {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            background-color: #fff;
            color: #333;
        }

        body.dark form input,
        body.dark form select {
            background-color: #fff;
            color: #333;
            border: 2px solid var(--cor-principal);
        }

        form button {
            margin-top: 25px;
            background-color: var(--cor-principal);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            font-size: 1.1rem;
            width: 100%;
            box-shadow: 0 3px 7px rgba(0,0,0,0.15);
        }

        form button:hover {
            background-color: var(--cor-secundaria);
            box-shadow: 0 5px 12px rgba(0,0,0,0.25);
        }

        .tema-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 8px 12px;
            border-radius: 6px;
            background-color: var(--cor-secundaria);
            color: white;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="tema-toggle" onclick="toggleTema()">🌗 Alternar Tema</div>

<header>
    <h1>Itens do Pedido</h1>
</header>

<form action="salvar_item_pedido.php" method="POST">
    <label for="id_pedido">Pedido:</label>
    <select id="id_pedido" name="id_pedido" required>
        <option value="">Selecione o pedido</option>
        <?php foreach ($pedidos as $pedido): ?>
            <option value="<?= $pedido['id_pedido'] ?>">
                #<?= $pedido['id_pedido'] ?> - <?= date("d/m/Y", strtotime($pedido['data_pedido'])) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="id_produto">Produto:</label>
    <select id="id_produto" name="id_produto" required>
        <option value="">Selecione o produto</option>
        <?php foreach ($produtos as $produto): ?>
            <option value="<?= $produto['id'] ?>"><?= htmlspecialchars($produto['descricao']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="quantidade">Quantidade:</label>
    <input type="number" id="quantidade" name="quantidade" required min="1">

    <label for="preco">Preço (R$):</label>
    <input type="number" id="preco" name="preco" step="0.01" required>

    <button type="submit">Adicionar Item</button>
</form>

<script>
function toggleTema() {
    document.body.classList.toggle('dark');
    localStorage.setItem('tema', document.body.classList.contains('dark') ? 'escuro' : 'claro');
}
if(localStorage.getItem('tema') === 'escuro') document.body.classList.add('dark');
</script>
</body>
</html>
