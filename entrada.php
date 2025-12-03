<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <form action="recebe_entrada.php" method="post">
        <label>E-mail:</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>
        
        <input type="submit" value="Entrar">
    </form>
    <p><a href="recebe_usuario.php">Ainda não tem cadastro?</a></p>
</body>
</html>