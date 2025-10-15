<?php
$servidor = "localhost";
$usuario  = "root";
$senha    = "";
$banco    = "mercado";
 
try {
    $pdo = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
    $id = $_GET['id'] ?? null;
 
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
 
        if ($stmt->execute()) {
            header ("Location: index.php?msg=Produto excluído com sucesso");
            
        } else {
            echo "Erro ao excluir produto.";
        }
    } else {
        echo "ID do produto não informado.";
    }
} catch (PDOException $e) {
    die("Erro: " . $e->getMessage());

}