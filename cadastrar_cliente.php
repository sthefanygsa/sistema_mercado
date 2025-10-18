<?php
include "conexao.php";

$mensagem = $_GET['msg'] ?? '';

// Inserir cliente
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['adicionar'])) {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $endereco = $_POST['endereco'] ?? '';
    $sexo = $_POST['sexo'] ?? '';
    $tipo_cliente = $_POST['tipo_cliente'] ?? '';

    if ($nome && $email) {
        $sql = "INSERT INTO clientes (nome, email, telefone, endereco, sexo, tipo_cliente)
                VALUES (:nome, :email, :telefone, :endereco, :sexo, :tipo_cliente)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':email' => $email,
            ':telefone' => $telefone,
            ':endereco' => $endereco,
            ':sexo' => $sexo,
            ':tipo_cliente' => $tipo_cliente
        ]);
        header("Location: clientes.php?msg=" . urlencode("Cliente cadastrado com sucesso!"));
        exit;
    } else {
        $mensagem = "Preencha os campos obrigatórios!";
    }
}

// Excluir cliente
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $pdo->prepare("DELETE FROM clientes WHERE id = :id")->execute([':id' => $id]);
    header("Location: clientes.php?msg=" . urlencode("Cliente excluído com sucesso!"));
    exit;
}

// Buscar clientes
$clientes = $pdo->query("SELECT * FROM clientes ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Clientes</title>
<style>
:root {
    --cor-principal: #5a189a; 
    --cor-secundaria: #9d4edd; 
    --cor-fundo: #f5f5f5; 
    --cor-texto: #333333; 
    --cor-borda: #ddd;
    --cor-sucesso: #4caf50;
    --cor-erro: #f44336;
}

body.dark {
    --cor-fundo: #1e1e2f; 
    --cor-texto: #e0e0e0; 
    --cor-secundaria: #be95ff; 
    --cor-principal: #9d4edd; 
    --cor-borda: #444;
}

body {
    font-family: Arial, sans-serif;
    margin: 20px auto;
    max-width: 900px;
    background: var(--cor-fundo);
    color: var(--cor-texto);
    transition: all 0.3s ease;
}

header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

h1 {
    color: var(--cor-principal);
}

.tema-toggle {
    padding: 8px 12px;
    border-radius: 6px;
    background-color: var(--cor-secundaria);
    color: white;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.tema-toggle:hover {
    background-color: var(--cor-principal);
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

form {
    background: var(--cor-fundo);
    padding: 25px 35px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    border: 2px solid var(--cor-principal);
    transition: background 0.3s ease, border-color 0.3s ease;
    margin-bottom: 30px;
}

body.dark form {
    background: #2b2b40; 
    box-shadow: 0 4px 10px rgba(0,0,0,0.4);
}

form h2 {
    color: var(--cor-principal);
    text-align: center;
    margin-bottom: 15px;
}

form label {
    display: block;
    margin: 12px 0 5px;
    font-weight: 700;
    color: var(--cor-texto);
}

form input, form select {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid var(--cor-borda);
    border-radius: 8px;
    font-size: 1rem;
    margin-bottom: 10px;
    box-sizing: border-box;
    background-color: #fff; 
    color: #333;
    transition: border-color 0.3s ease;
}

body.dark form input, body.dark form select {
    background-color: #fff; 
    color: #333;
    border: 2px solid var(--cor-principal);
}

form input:focus, form select:focus {
    border-color: var(--cor-principal);
    outline: none;
    box-shadow: 0 0 6px var(--cor-principal);
}

form button {
    margin-top: 15px;
    background-color: var(--cor-principal);
    border: none;
    color: white;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease;
    width: 100%;
}

form button:hover {
    background-color: var(--cor-secundaria);
}

table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

table thead {
    background-color: var(--cor-principal);
    color: white;
}

table th, table td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid var(--cor-borda);
}

table tbody tr:nth-child(even) {
    background-color: rgba(0, 0, 0, 0.03);
}

body.dark table tbody tr:nth-child(even) {
    background-color: rgba(255, 255, 255, 0.05);
}

a {
    color: var(--cor-secundaria);
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    color: var(--cor-principal);
}
</style>
</head>
<body>

<header>
    <h1>Gerenciar Clientes</h1>
    <div class="tema-toggle" onclick="toggleTema()">🌗 Alternar Tema</div>
</header>

<?php if ($mensagem): ?>
    <div class="mensagem"><?= htmlspecialchars($mensagem) ?></div>
<?php endif; ?>

<form method="POST">
    <h2>Adicionar Novo Cliente</h2>

    <label>Nome:</label>
    <input type="text" name="nome" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Telefone:</label>
    <input type="text" name="telefone">

    <label>Endereço:</label>
    <input type="text" name="endereco">

    <label>Sexo:</label>
    <select name="sexo">
        <option value="">Selecione</option>
        <option value="Feminino">Feminino</option>
        <option value="Masculino">Masculino</option>
    </select>

    <label>Tipo de Cliente:</label>
    <select name="tipo_cliente">
        <option value="">Selecione</option>
        <option value="C">Comum</option>
        <option value="V">VIP</option>
    </select>

    <button type="submit" name="adicionar">Cadastrar Cliente</button>
</form>

<h2 style="color: var(--cor-principal); text-align:center;">Lista de Clientes</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Tipo</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($clientes): ?>
        <?php foreach ($clientes as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['nome']) ?></td>
                <td><?= htmlspecialchars($c['email']) ?></td>
                <td><?= htmlspecialchars($c['telefone']) ?></td>
                <td><?= $c['tipo_cliente'] ?></td>
                <td>
                    <a href="editar_cliente.php?id=<?= $c['id'] ?>">✏️</a> |
                    <a href="clientes.php?excluir=<?= $c['id'] ?>" onclick="return confirm('Excluir cliente?')">🗑️</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="6">Nenhum cliente cadastrado.</td></tr>
    <?php endif; ?>
</tbody>

