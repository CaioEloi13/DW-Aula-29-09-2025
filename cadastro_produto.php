<?php
require 'conexao.php';
if (!isset($_SESSION['id'])) {
    header("Location: entrada.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
</head>
<body>
    <h2>Cadastrar novo produto</h2>
    <form action="salva_produto.php" method="post">
        <label>Nome do produto:</label><br>
        <input type="text" name="nome_produto" required style="width:300px;"><br><br>
        <input type="submit" value="Cadastrar Produto">
    </form>
    <br><a href="mostra.php">← Voltar para lista</a>
</body>
</html>