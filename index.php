<?php
$servidor = "localhost";
$usuario  = "root";
$senha    = "";
$banco    = "mercado";

include "cadastrar_produto.php";
try {
    $pdo = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $mensagem = $_GET['msg'] ?? '';

$filtro_descricao = $_GET['filtro_descricao'] ?? '';
$filtro_qtd_min = $_GET['filtro_qtd_min'] ?? '';
$filtro_preco_max = $_GET['filtro_preco_max'] ?? '';

$sql = "SELECT * FROM produtos WHERE 1=1";
$params = [];

if ($filtro_descricao !== '') {
    $sql .= " AND descricao LIKE :descricao";
    $params[':descricao'] = '%' . $filtro_descricao . '%';
}

if ($filtro_qtd_min !== '') {
    $sql .= " AND qtd_estoque >= :qtd_min";
    $params[':qtd_min'] = $filtro_qtd_min;
}

if ($filtro_preco_max !== '') {
    $sql .= " AND preco <= :preco_max";
    $params[':preco_max'] = $filtro_preco_max;
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);


} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Cadastro de Produto - Index</title>
    <style>
        
        body {
            font-family: Arial, sans-serif;
            margin: 20px auto;
            max-width: 900px;
            background: #FBF8CC; 
            color: #333;
        }
        header h1 {
            text-align: center;
            color: #8EECF5; 
            text-shadow: 1px 1px 2px #A3C4F3;
        }
        .mensagem {
            background-color: #B9FBC0; 
            color: #3c763d;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
            box-shadow: 0 0 5px #98F5E1;
            font-weight: bold;
        }
        section {
            background: #FDE4CF; 
            padding: 20px 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border: 2px solid #FFC0CB;
        }
        .filtro {
    background: #E0BBE4;
    padding: 20px 30px;
    border-radius: 15px;
    margin-bottom: 25px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    border: 2px solid #D9F0FF;
}
.filtro h2 {
    margin-top: 0;
    color: #6A0572;
}
.filtro form input,
.filtro form button {
    margin-top: 8px;
}

        section h2 {
            margin-top: 0;
            color: #F1C0E8; 
            text-shadow: 0 0 4px #CFBAF0;
        }
        form label {
            display: block;
            margin: 12px 0 5px;
            font-weight: 700;
            color: #90DBF4; 
        }
        form input[type="text"],
        form input[type="number"] {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #CFBAF0; 
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }
        form input[type="text"]:focus,
        form input[type="number"]:focus {
            border-color: #8EECF5; 
            outline: none;
            box-shadow: 0 0 8px #8EECF5;
        }
        form button {
            margin-top: 20px;
            background-color: #A3C4F3; 
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
            box-shadow: 0 3px 7px rgba(0,0,0,0.15);
        }
        form button:hover {
            background-color: #90DBF4; 
            box-shadow: 0 5px 12px rgba(0,0,0,0.25);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #FFCFD2; 
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        table thead {
            background-color: #CFBAF0; 
            color: #333;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        table th, table td {
            padding: 14px 18px;
            border-bottom: 1px solid #F1C0E8;
            text-align: center;
        }
        table tbody tr:nth-child(even) {
            background-color: #F1C0E8; 
        }
        .acoes button {
            margin: 0 5px;
            padding: 6px 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: background-color 0.3s ease;
        }
        .btn-editar {
            background-color: #8EECF5; 
            color: #333;
        }
        .btn-editar:hover {
            background-color: #90DBF4;
            color: #000;
        }
        .btn-excluir {
            background-color: #F1C0E8; 
            color: #a33;
        }
        .btn-excluir:hover {
            background-color: #CFBAF0;
            color: #800;
        }
    </style>
</head>
<body>

<header>
    <h1>Cadastro de Produto</h1>
</header>

<main>

    <?php if ($mensagem): ?>
        <div class="mensagem"><?= htmlspecialchars($mensagem) ?></div>
    <?php endif; ?>

    <section class="formulario">
        <h2>Adicionar Novo Produto</h2>
        <form action="cadastrar_produto.php" method="POST">
            <label for="descricao">Descrição:</label>
            <input type="text" id="descricao" name="descricao" required />

            <label for="qtd_estoque">Quantidade em Estoque:</label>
            <input type="number" id="qtd_estoque" name="qtd_estoque" required min="0" />

            <label for="preco">Preço:</label>
            <input type="number" id="preco" name="preco" step="0.01" min="0" placeholder="R$ 0,00" required />

            <button type="submit">Cadastrar Produto</button>
        </form>
    </section>

    <section class="lista">
        <h2>Produtos Cadastrados</h2>
        
        <section class="filtro">
    <h2>Filtrar Produtos</h2>
    <form method="GET" action="index.php">
        <label for="filtro_descricao">Descrição contém:</label>
        <input type="text" id="filtro_descricao" name="filtro_descricao" value="<?= htmlspecialchars($_GET['filtro_descricao'] ?? '') ?>" />

        <label for="filtro_qtd_min">Quantidade mínima:</label>
        <input type="number" id="filtro_qtd_min" name="filtro_qtd_min" min="0" value="<?= htmlspecialchars($_GET['filtro_qtd_min'] ?? '') ?>" />

        <label for="filtro_preco_max">Preço máximo (R$):</label>
        <input type="number" id="filtro_preco_max" name="filtro_preco_max" step="0.01" min="0" value="<?= htmlspecialchars($_GET['filtro_preco_max'] ?? '') ?>" />

        <button type="submit">Aplicar Filtro</button>
        <a href="index.php"><button type="button">Limpar Filtro</button></a>
    </form>
</section>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descrição</th>
                    <th>Quantidade em Estoque</th>
                    <th>Preço (R$)</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($produtos): ?>
                <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td><?= $produto['id'] ?></td>
                        <td><?= htmlspecialchars($produto['descricao']) ?></td>
                        <td><?= htmlspecialchars($produto['qtd_estoque']) ?></td>
                        <td><?= number_format($produto['preco'], 2, ',', '.') ?></td>
                        <td class="acoes">
                            <a href="editar_produto.php?id=<?= $produto['id'] ?>">
                                <button class="btn-editar" type="button">Editar</button>
                            </a>
                            <a href="excluir.php?id=<?= $produto['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir este produto?');">
                                <button class="btn-excluir" type="button">Excluir</button>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">Nenhum produto cadastrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>
</body>
</html>

