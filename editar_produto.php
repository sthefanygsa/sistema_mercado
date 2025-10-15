<?php
$servidor = "localhost";
$usuario  = "root";
$senha    = "";
$banco    = "mercado";
 
try {
    $pdo = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
    $id = $_GET['id'] ?? null;
 
    if (!$id) {
        die("ID do produto não informado.");
    }
 
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
 

    if (!$produto) {
        die("Produto não encontrado.");
    }
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());   
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Editar Produto</title>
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
            margin-bottom: 30px;
        }
        form {
            background: #FDE4CF; 
            padding: 25px 35px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border: 2px solid #FFC0CB;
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
            margin-top: 25px;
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
            display: block;
            width: 100%;
        }
        form button:hover {
            background-color: #90DBF4; 
            box-shadow: 0 5px 12px rgba(0,0,0,0.25);
        }
    </style>
</head>
<body>

<header>
    <h1>Editar Produto</h1>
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
</body>
</html>

