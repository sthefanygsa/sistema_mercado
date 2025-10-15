<?php
include "conexao.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    // Redireciona de volta para a lista se o ID não for fornecido
    header("Location: index.php?msg=" . urlencode("Erro: ID do produto não informado."));
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$produto) {
        // Redireciona de volta para a lista se o produto não for encontrado
        header("Location: index.php?msg=" . urlencode("Erro: Produto não encontrado."));
        exit();
    }
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Editar Produto - ID <?= $produto['id'] ?></title>
    <style>
        :root {
            --cor-principal: #5a189a; /* Roxo Escuro */
            --cor-secundaria: #9d4edd; /* Roxo Médio */
            --cor-fundo: #f5f5f5; /* Fundo Claro */
            --cor-texto: #333333; /* Texto Escuro */
        }

        body.dark {
            --cor-fundo: #1e1e2f; /* Fundo Escuro */
            --cor-texto: #e0e0e0; /* Texto Claro */
            --cor-secundaria: #be95ff; /* Roxo Médio Brilhante */
            --cor-principal: #9d4edd; /* Roxo Escuro Brilhante */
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
            text-shadow: none; /* Remove a sombra antiga */
        }

        form {
            background: var(--cor-fundo); 
            padding: 25px 35px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border: 2px solid var(--cor-principal);
            transition: background 0.3s ease, border-color 0.3s ease;
        }
        
        body.dark form {
            background: #2b2b40; /* Fundo do formulário Escuro */
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        }

        form label {
            display: block;
            margin: 12px 0 5px;
            font-weight: 700;
            color: var(--cor-texto); /* Usa a cor do texto do tema */
        }

        form input[type="text"],
        form input[type="number"] {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #ddd; 
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.3s ease, background-color 0.3s ease, color 0.3s ease;
            background-color: #fff; /* Input branco no tema claro */
            color: #333; /* Texto preto no tema claro */
        }
        
        /* Inputs brancos e texto escuro no modo escuro */
        body.dark form input[type="text"],
        body.dark form input[type="number"] {
            background-color: #fff; 
            color: #333; 
            border: 2px solid var(--cor-principal);
        }
        
        form input:focus {
            border-color: var(--cor-principal); 
            outline: none;
            box-shadow: 0 0 6px var(--cor-principal);
        }

        form button {
            margin-top: 25px;
            background-color: var(--cor-principal); 
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 8px; /* Ajustado para 8px para consistência */
            font-weight: 700;
            cursor: pointer;
            font-size: 1.1rem;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            display: block;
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
            transition: background-color 0.3s ease;
        }

    </style>
</head>
<body>

<div class="tema-toggle" onclick="toggleTema()">🌗 Alternar Tema</div>

<header>
    <h1>Editar Produto - ID #<?= $produto['id'] ?></h1>
</header>

<form action="atualizar_produto.php" method="POST">
    <input type="hidden" name="id" value="<?= $produto['id'] ?>">

    <label for="descricao">Descrição:</label>
    <input type="text" id="descricao" name="descricao" value="<?= htmlspecialchars($produto['descricao']) ?>" required>

    <label for="qtd_estoque">Quantidade em Estoque:</label>
    <input type="number" id="qtd_estoque" name="qtd_estoque" value="<?= htmlspecialchars($produto['qtd_estoque']) ?>" required min="0">

    <label for="preco">Preço:</label>
    <input type="number" id="preco" name="preco" step="0.01" value="<?= htmlspecialchars($produto['preco']) ?>" min="0">

    <button type="submit">Salvar Alterações</button>
</form>

<script>
function toggleTema() {
    document.body.classList.toggle('dark');
    if(document.body.classList.contains('dark')) {
        localStorage.setItem('tema', 'escuro');
    } else {
        localStorage.setItem('tema', 'claro');
    }
}

// Aplica o tema salvo ao carregar a página
if(localStorage.getItem('tema') === 'escuro') {
    document.body.classList.add('dark');
}
</script>

</body>
</html>
