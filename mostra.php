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
    <title>Produtos - Opina</title>
    <style>
        .produto { border: 1px solid #ccc; padding: 15px; margin: 15px 0; }
        .comentario { margin-left: 20px; font-size: 0.9em; color: #555; }
    </style>
</head>
<body>
    <h1>Bem-vindo, <?= htmlspecialchars($_SESSION['nome']) ?>!</h1>
    <p><a href="cadastro_produto.php">+ Cadastrar novo produto</a> | <a href="sair.php">Sair</a></p>

    <?php if (isset($_GET['msg'])) echo "<p><strong>" . htmlspecialchars($_GET['msg']) . "</strong></p>"; ?>

    <h2>Produtos cadastrados</h2>
    <?php
    $sql = "SELECT p.*, u.nome as criador FROM produtos p 
            JOIN usuarios u ON p.id_criador = u.id 
            ORDER BY p.id DESC";
    $produtos = $conexao->query($sql);

    foreach ($produtos as $p) {
        echo "<div class='produto'>";
        echo "<h3>" . htmlspecialchars($p['nome']) . "</h3>";
        echo "<small>Criado por: " . htmlspecialchars($p['criador']) . "</small>";

        // Formulário de comentário com campo hidden
        echo "<form action='cadastro_comentario.php' method='post'>";
        echo "<input type='hidden' name='id_produto' value='" . $p['id'] . "'>";
        echo "<br><textarea name='comentario' placeholder='Escreva seu comentário...' required style='width:100%;height:60px;'></textarea><br>";
        echo "<input type='submit' value='Comentar'>";
        echo "</form>";

        // Exibir comentários existentes
        $sql_com = "SELECT c.comentario, c.data_comentario, u.nome as autor 
                    FROM comentarios c 
                    JOIN usuarios u ON c.id_comentador = u.id 
                    WHERE c.id_produto = :id_produto 
                    ORDER BY c.data_comentario DESC";
        $sth_com = $conexao->prepare($sql_com);
        $sth_com->execute([':id_produto' => $p['id']]);
        $comentarios = $sth_com->fetchAll();

        foreach ($comentarios as $c) {
            echo "<div class='comentario'>";
            echo "<strong>" . htmlspecialchars($c['autor']) . "</strong> em " . date('d/m/Y H:i', strtotime($c['data_comentario']));
            echo "<br>" . nl2br(htmlspecialchars($c['comentario']));
            echo "</div>";
        }

        echo "</div>";
    }
    ?>
</body>
</html>