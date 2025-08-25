<?php

    include 'db.php';

    $id = $_GET['id'];

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        $nome = $_POST['nome'];
        $cidade = $_POST['cidade'];

        $sql = "UPDATE times SET nome ='$nome', cidade ='$cidade' WHERE id = $id";

        if($conn ->query($sql) === true){
            echo "Registro editado com sucesso.";
        }else{
            echo "Erro" . $sql . "<br>" . $conn->error;
        }

        $conn -> close();
        header("Location: read.php");
        exit();
    }

    $sql = "SELECT * FROM times WHERE id=$id";
    $result = $conn -> query($sql);
    $row = $result -> fetch_assoc();

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Time</title>
</head>
<body>
    <h1>Editar Time</h1>
    <?php if ($erro): ?>
        <p style="color:red"><?= $erro ?></p>
    <?php elseif ($sucesso): ?>
        <p style="color:green"><?= $sucesso ?></p>
    <?php endif; ?>

    <?php if (!$erro): ?>
        <form method="post">
            <label for="nome">Nome do Time:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nome) ?>" required>
            <button type="submit">Salvar</button>
            <a href="read.php">Cancelar</a>
        </form>
    <?php else: ?>
        <a href="read.php">Voltar à lista</a>
    <?php endif; ?>
</body>
</html>
