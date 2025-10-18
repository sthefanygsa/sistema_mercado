<?php
include "conexao.php";

$mensagem = '';
if (!empty($_GET['msg'])) {
    $mensagem = $_GET['msg'];
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $descricao   = $_POST['descricao'] ?? null;
    $qtd_estoque = $_POST['qtd_estoque'] ?? null;
    $preco       = $_POST['preco'] ?? null;

    if ($descricao && $qtd_estoque && $preco) {
        try {
            $sql = "INSERT INTO produtos (descricao, qtd_estoque, preco)
                    VALUES (:descricao, :qtd_estoque, :preco)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":descricao", $descricao);
            $stmt->bindParam(":qtd_estoque", $qtd_estoque);
            $stmt->bindParam(":preco", $preco);

            if ($stmt->execute()) {
                $mensagem = "Produto cadastrado com sucesso!";
            } else {
                $mensagem = "Erro ao cadastrar produto.";
            }

        } catch (PDOException $e) {
            die("Erro: " . $e->getMessage());
        }
    } else {
        $mensagem = "Preencha todos os campos obrigatórios.";
    }
}

$filtro_descricao = $_GET['filtro_descricao'] ?? '';
$filtro_qtd_min = $_GET['filtro_qtd_min'] ?? '';
$filtro_preco_max = $_GET['filtro_preco_max'] ?? '';

try {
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
<meta charset="UTF-8">
<title>Cadastro de Produto</title>
<style>
:root {
    --cor-principal: #5a189a;
    --cor-secundaria: #9d4edd;
    --cor-fundo: #f5f5f5;
    --cor-texto: #333333;
    --cor-sucesso: #4caf50; 
    --cor-erro: #f44336; 
}

body.dark {
    --cor-fundo: #1e1e2f;
    --cor-texto: #e0e0e0;
    --cor-secundaria: #be95ff;
    --cor-principal: #9d4edd;
    --cor-sucesso: #66bb6a;
    --cor-erro: #ef5350;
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
    margin-bottom: 25px;
}

.mensagem {
    background-color: var(--cor-sucesso);
    color: white;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
    font-weight: bold;
}

section {
    background: var(--cor-fundo);
    padding: 20px 25px;
    border-radius: 12px;
    margin-bottom: 30px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    border: 2px solid var(--cor-principal);
}

section h2 {
    margin-top: 0;
    color: var(--cor-principal);
}

form label {
    display: block;
    margin: 10px 0 5px;
    font-weight: 600;
}

form input[type="text"],
form input[type="number"],
.filtro form input[type="text"],
.filtro form input[type="number"] {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #ddd;
    border-radius: 6px;
    font-size: 1rem;
    margin-bottom: 10px;
    box-sizing: border-box;
}

body.dark .formulario input[type="text"],
body.dark .formulario input[type="number"],
body.dark .filtro form input[type="text"],
body.dark .filtro form input[type="number"] {
    background-color: #fff; 
    color: #333; 
    border: 2px solid var(--cor-principal);
}

form input:focus,
.filtro form input:focus {
    border-color: var(--cor-principal);
    outline: none;
    box-shadow: 0 0 6px var(--cor-principal);
}

form button,
.filtro form button,
.main-btn {
    width: 100%;
    margin-top: 10px;
    background-color: var(--cor-principal);
    border: none;
    color: white;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease;
}

form button:hover,
.filtro form button:hover,
.main-btn:hover {
    background-color: var(--cor-secundaria);
}

table {
    width: 100%;
    border-collapse: collapse;
    background: var(--cor-fundo);
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    margin-top: 20px;
}

body.dark table {
    background: #2b2b40;
    border: 2px solid var(--cor-principal);
}

table thead {
    background-color: var(--cor-principal);
    color: white;
    font-weight: bold;
    text-transform: uppercase;
}

body.dark table thead {
    background-color: var(--cor-principal);
    color: var(--cor-texto);
}

table th, table td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

body.dark table th, 
body.dark table td {
    border-bottom: 1px solid #444;
}

table tbody tr:nth-child(even) {
    background-color: rgba(0,0,0,0.05);
}

body.dark table tbody tr:nth-child(even) {
    background-color: #383852;
}

.acoes button {
    margin: 0 5px;
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.9rem;
    transition: background-color 0.3s ease;
}

.btn-editar {
    background-color: var(--cor-secundaria);
    color: white;
}

.btn-editar:hover {
    background-color: var(--cor-principal);
}

.btn-excluir {
    background-color: var(--cor-erro);
    color: white;
}

.btn-excluir:hover {
    background-color: #d32f2f;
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
    <h1>Cadastro de Produto</h1>
</header>

<main>
<?php if (!empty($mensagem)): ?>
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
        <a href="index.php"><button type="button" class="main-btn">Home</button></a>
    </form>
</section>

<section class="filtro">
    <h2>Filtrar Produtos</h2>
    <form method="GET" action="cadastrar_produto.php">
        <label for="filtro_descricao">Descrição contém:</label>
        <input type="text" id="filtro_descricao" name="filtro_descricao" value="<?= htmlspecialchars($_GET['filtro_descricao'] ?? '') ?>" />

        <label for="filtro_qtd_min">Quantidade mínima:</label>
        <input type="number" id="filtro_qtd_min" name="filtro_qtd_min" min="0" value="<?= htmlspecialchars($_GET['filtro_qtd_min'] ?? '') ?>" />

        <label for="filtro_preco_max">Preço máximo (R$):</label>
        <input type="number" id="filtro_preco_max" name="filtro_preco_max" step="0.01" min="0" value="<?= htmlspecialchars($_GET['filtro_preco_max'] ?? '') ?>" />

        <button type="submit">Aplicar Filtro</button>
        <a href="cadastrar_produto.php"><button type="button">Limpar Filtro</button></a>
    </form>
</section>

<section class="lista">
    <h2>Produtos Cadastrados</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Quantidade</th>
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
                        <a href="editar_produto.php?id=<?= $produto['id'] ?>"><button class="btn-editar" type="button">Editar</button></a>
                        <a href="excluir_produto.php?id=<?= $produto['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir este produto?');"><button class="btn-excluir" type="button">Excluir</button></a>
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

<script>
function toggleTema() {
    document.body.classList.toggle('dark');
    if(document.body.classList.contains('dark')) {
        localStorage.setItem('tema', 'escuro');
    } else {
        localStorage.setItem('tema', 'claro');
    }
}
if(localStorage.getItem('tema') === 'escuro') document.body.classList.add('dark');
</script>

</body>
</html>
