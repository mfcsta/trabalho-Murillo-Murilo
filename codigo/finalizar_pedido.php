<?php
require_once "conexao.php";
require_once "verificar_sessao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Finalizar Pedido</title>
</head>

<body>

<h1>Finalizar Pedido</h1>

<?php

$total = 0;

if (isset($_POST['equipamento'])) {

    $equipamentos = $_POST['equipamento'];

    $i = 0;

    while ($i < count($equipamentos)) {

        $idequipamento = $equipamentos[$i];

        $sql = "SELECT * FROM equipamento
                WHERE idequipamento = $idequipamento";

        $resultado = mysqli_query($conexao, $sql);

        $produto = mysqli_fetch_assoc($resultado);

        if ($produto != null) {
            echo "<img src='imagens/{$produto['foto']}' alt='Foto do Equipamento' width='150'>";
            echo "<br>";
            echo "<strong>Produto:</strong>" . $produto['nome'] . "<br>";
            echo "<strong>Descrição:</strong>" . $produto['descricao'] . "<br>";
            echo "<strong>Preço: R$ </strong>" . number_format($produto['preco'], 2,',', '.') . "<br>";
            echo "<hr>";
            
            $total = $total + $produto['preco'];
        }

    echo "<form method='POST'>";

    $i = 0;

    while ($i < count($equipamentos)) {

        echo "<input type='hidden' name='equipamento[]'
        value='" . $equipamentos[$i] . "'>";

        $i = $i + 1;

    }

    echo "<input type='submit' name='confirmar'
    value='Confirmar pedido'>";

    echo "</form>";
    }
} else {

    echo "Nenhum produto selecionado.";

}

if (isset($_POST['confirmar'])) {

    $equipamentos = $_POST['equipamento'];

    $i = 0;

    while ($i < count($equipamentos)) {

<<<<<<< Updated upstream
        $idequipamentos = $equipamentos[$i];
        $idusuario = $usuario[$i];

        $sql = "INSERT INTO compra
                (idequipamento, idusuario)
                VALUES ($idequipamento, $idusuario)";
=======
        $id = $equipamentos[$i];

        $sql = "INSERT INTO compra
                (idequipamento, idusuario)
                VALUES ($id, $idusuario)";
>>>>>>> Stashed changes

        mysqli_query($conexao, $sql);

        $i = $i + 1;

    }

    echo "Pedido realizado com sucesso!";

}

?>

</body>
</html>
