<?php

    include 'db.php';

    $sql = "select * from times";
    $result = $conn -> query($sql);

    if ($result -> num_rows > 0){

        echo "<table border='1'>
            <tr>
                <th> ID </th>
                <th> Nome </th>
                <th> Cidade </th>
                <th> Editar/Excluir </th>
            </tr>";

        while( $row = $result -> fetch_assoc()){

            echo" <tr>
                        <td> {$row['id']} </td>
                        <td> {$row['nome']} </td>
                        <td> {$row['cidade']} </td>        
                        <td>
                            <a href='update.php?id={$row['id']}'>Editar<a>
                            <a href='delete.php?id={$row['id']}'>Excluir<a>
                        </td>           
                        ";

        };

        echo "</table>";
    }else{
        echo "Nenhum Registro Encontrado";
    };

    $conn -> close();
?>

<a href="create.php">Inserir novo registro.</a>
