<?php
include "conexao.php";

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header("Location: index.php?msg=" . urlencode("Produto excluído com sucesso"));
            exit;
        } else {
            echo "Erro ao excluir produto.";
        }
    } catch (PDOException $e) {
        die("Erro: " . $e->getMessage());
    }
} else {
    echo "ID do produto não informado.";
}
