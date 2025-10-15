<?php
include "conexao.php";

$mensagem = "";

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

    // redireciona pra index com mensagem (opcional: passa a mensagem via GET se quiser)
    header("Location: index.php?msg=" . urlencode($mensagem));
    exit;
}

// busca produtos para listar
$stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
