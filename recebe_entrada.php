<?php
require 'conexao.php';

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT id, nome, senha FROM usuarios WHERE email = :email LIMIT 1";
$sth = $conexao->prepare($sql);
$sth->bindParam(':email', $email);
$sth->execute();

$usuario = $sth->fetch(PDO::FETCH_ASSOC);

if ($usuario && password_verify($senha, $usuario['senha'])) {
    $_SESSION['id'] = $usuario['id'];
    $_SESSION['nome'] = $usuario['nome'];
    header("Location: mostra.php");
    exit;
} else {
    echo "E-mail ou senha inválidos!<br>";
    echo '<a href="entrada.php">Tentar novamente</a>';
}
?>