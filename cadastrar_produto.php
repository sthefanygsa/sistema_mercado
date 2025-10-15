<?php
$servidor = "localhost";
$usuario  = "root";
$senha    = "";
$banco    = "mercado";
 
try {
    $pdo = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
    $mensagem = "";
 
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $descricao        = $_POST['descricao'] ?? null;
        $qtd_estoque       = $_POST['qtd_estoque'] ?? null;
        $preco    = $_POST['preco'] ?? null;
 
        if ($descricao && $qtd_estoque && $preco) {
            $sql = "INSERT INTO produtos
                    (descricao, qtd_estoque, preco)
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
        } else {
            $mensagem = "Preencha todos os campos obrigatórios.";
        }
        header ("Location: index.php");

    }
 
    $stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
    $produto = $stmt->fetchAll(PDO::FETCH_ASSOC);
 
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

?>
 
