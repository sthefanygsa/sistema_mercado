<?php
$servidor = "localhost";
$usuario  = "root";
$senha    = "";
$banco    = "mercado";
 
try {
    $pdo = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
    $id          = $_POST['id'] ?? null;
    $descricao        = $_POST['descricao'] ?? null;
    $qtd_estoque       = $_POST['qtd_estoque'] ?? null;
    $preco    = $_POST['preco'] ?? null;
   
    if ($id && $descricao && $qtd_estoque && $preco) {
        $sql = "UPDATE produtos
                   SET descricao = :descricao, qtd_estoque = :qtd_estoque, preco = :preco
                     WHERE id = :id";
 
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":descricao", $descricao);
        $stmt->bindParam(":qtd_estoque", $qtd_estoque);
        $stmt->bindParam(":preco", $preco);
 
        if ($stmt->execute()) {
            header("Location: index.php?msg=Produto atualizado com sucesso");
            exit;
        } else {
            echo "Erro ao atualizar produto.";
        }
    } else {
        echo "Preencha todos os campos obrigatórios.";
    }
} catch (PDOException $e) {
    die("Erro: " . $e->getMessage());
}