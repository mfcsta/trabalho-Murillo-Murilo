<?php
require_once "conexao.php";
require_once "verificar_sessao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Finalizar Pedido</title>
    <style>
        body {
            background-color: #F2E4D1;
        }
    </style>
</head>

<body>

<h1>Finalizar Pedido</h1>

<?php


    if (isset($_SESSION['idusuario']) && isset($_POST['equipamento'])) {
        $idusuario = $_SESSION['idusuario'];
        $equipamentos = $_POST['equipamento'];

        $sucesso = true;


        foreach ($equipamentos as $idequipamento) {
            $sql = "INSERT INTO compra (idusuario, idequipamento) VALUES ('$idusuario', '$idequipamento')";
            if (!mysqli_query($conexao, $sql)) {
                $sucesso = false;
            }
        }

        if ($sucesso) {
            echo "<h2>Pedido Finalizado com Sucesso!</h2>";
            echo "<p>Todos os seus itens foram salvos no pedido.</p>";
        } else {
            echo "<p>Erro ao salvar alguns itens do pedido.</p>";
        }

    } else {
        echo "<p>Erro: Usuário não logado ou nenhum produto enviado.</p>";
    }
?>

</body>
</html>
