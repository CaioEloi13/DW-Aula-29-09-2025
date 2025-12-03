<?php
require 'conexao.php';

if (!isset($_SESSION['id'])) {
    header("Location: entrada.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_produto = $_POST['id_produto'];
    $comentario = trim($_POST['comentario']);
    $id_comentador = $_SESSION['id'];

    $sql = "INSERT INTO comentarios (comentario, id_produto, id_comentador) 
            VALUES (:comentario, :id_produto, :id_comentador)";
    $sth = $conexao->prepare($sql);
    $sth->bindParam(':comentario', $comentario);
    $sth->bindParam(':id_produto', $id_produto);
    $sth->bindParam(':id_comentador', $id_comentador);

    if ($sth->execute()) {
        header("Location: mostra.php");
        exit;
    } else {
        echo "Erro ao salvar comentário.";
    }
}
?>