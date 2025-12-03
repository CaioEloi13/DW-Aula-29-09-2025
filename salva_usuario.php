<?php
require 'conexao.php';

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // senha criptografada!

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
$sth = $conexao->prepare($sql);
$sth->bindParam(':nome', $nome);
$sth->bindParam(':email', $email);
$sth->bindParam(':senha', $senha);

if ($sth->execute()) {
    echo "Usuário <strong>$nome</strong> cadastrado com sucesso!<br>";
    echo '<a href="recebe_usuario.php">Cadastrar outro</a> | <a href="entrada.php">Fazer login</a>';
} else {
    echo "Erro ao cadastrar usuário.";
}
?>