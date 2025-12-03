<?php
require 'conexao.php';
if (!isset($_SESSION['id'])) die("Acesso negado");

$nome = $_POST['nome_produto'];
$id_criador = $_SESSION['id'];

$sql = "INSERT INTO produtos (nome, id_criador) VALUES (:nome, :id_criador)";
$sth = $conexao->prepare($sql);
$sth->bindParam(':nome', $nome);
$sth->bindParam(':id_criador', $id_criador);

if ($sth->execute()) {
    header("Location: mostra.php?msg=Produto+cadastrado+com+sucesso");
} else {
    echo "Erro ao cadastrar produto.";
}
?>