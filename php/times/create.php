<?php

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $cidade = $_POST['cidade'];    


    $sql = "insert into times (nome,cidade) value ('$nome','$cidade')";

    if ($conn->query($sql) === true) {
        echo "Novo Registro no Banco"; 
    } else {
        echo "Erro: " . $sql . "<br>" . $conn->error;
    };
    $conn->close();
};


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Time</title>
</head>
<body>
    <h1>Cadastrar Time</h1>
    <?php if ($erro): ?>
        <p style="color: red"><?= $erro ?></p>
    <?php endif; ?>
    <?php if ($sucesso): ?>
        <p style="color: green"><?= $sucesso ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="nome">Nome do Time:</label>
        <input type="text" id="nome" name="nome" required>
        <button type="submit">Cadastrar</button>
    </form>
    <br>
    <a href="index.php">Voltar</a>
</body>
</html>
