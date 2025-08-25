<?php

include 'db.php';

$id = $_GET['id'];

$sql = "delete from times where id=$id";

if($conn ->query($sql) === true){
            echo "Registro Excluído com Sucesso.";
        }else{
            echo "Erro: " . $sql . "<br>" . $conn->error;
        };

    $conn -> close();
    header("Location: create.php");

    exit();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Excluir Time</title>
</head>
<body>
    <h1>Excluir Time</h1>
    <?php if ($erro): ?>
        <p style="color:red"><?= $erro ?></p>
    <?php elseif ($sucesso): ?>
        <p style="color:green"><?= $sucesso ?></p>
    <?php elseif ($nome_time): ?>
        <p>Tem certeza que deseja excluir o time <strong><?= htmlspecialchars($nome_time) ?></strong>?</p>
        <form method="post">
            <button type="submit">Confirmar exclusão</button>
            <a href="read.php">Cancelar</a>
        </form>
    <?php endif; ?>

    <?php if (!$nome_time): ?>
        <a href="read.php">Voltar à lista</a>
    <?php endif; ?>
</body>
</html>
