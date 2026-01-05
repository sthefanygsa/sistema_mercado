<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Sistema de Gestão Comercial - Home</title>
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
    --cor-principal: #9d4edd;
    --cor-secundaria: #be95ff;
}

body {
    font-family: Arial, sans-serif;
    background: var(--cor-fundo);
    color: var(--cor-texto);
    text-align: center;
    margin: 50px auto;
}

h1 {
    color: var(--cor-principal);
    margin-bottom: 40px;
}

a.button {
    display: inline-block;
    margin: 15px;
    padding: 20px 30px;
    background-color: var(--cor-principal);
    color: white;
    text-decoration: none;
    font-weight: bold;
    border-radius: 10px;
    transition: background-color 0.3s ease;
}

a.button:hover {
    background-color: var(--cor-secundaria);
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

<h1>Sistema de Gestão Comercial</h1>

<a href="cadastrar_produto.php" class="button">Produtos</a>
<a href="cadastrar_cliente.php" class="button">Clientes</a>
<a href="cadastrar_pedido.php" class="button">Pedidos</a>
<a href="itens_pedido.php" class="button">Itens do Pedido</a>

<script>
function toggleTema() {
    document.body.classList.toggle('dark');
    localStorage.setItem('tema', document.body.classList.contains('dark') ? 'escuro' : 'claro');
}

if(localStorage.getItem('tema') === 'escuro') document.body.classList.add('dark');
</script>

</body>
</html>
