<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            background-color: #F2E4D1;
        }

        div {
            border-style: solid;
            padding: 10px;
            background-color: #efd49fff;
        }

        .negrito {
            font-weight: bold;
        }

        .popo {
            font-weight: bold;
            color: blue;
        }
    </style>
</head>

<body>
    <?php

    require_once "conexao.php";

    if (isset($_POST['equipamento'])) {

        $equipamentos = $_POST['equipamento'];

        $i = 0;

        while ($i < count($equipamentos)) {

            $idequipamento = $equipamentos[$i];

            $sql = "SELECT * FROM equipamento WHERE idequipamento = '$idequipamento'";

            $resultado = mysqli_query($conexao, $sql);

            while ($dados = mysqli_fetch_array($resultado)) {

                $foto = $dados['foto'];
                $nome = $dados['nome'];
                $preco = $dados['preco'];
                $descricao = $dados['descricao'];


                    echo "<input type='checkbox' name='equipamento[]' value='$idequipamento' form='finalizar_pedido'>";

                    echo "<div>";
                    echo "<img src='imagens/$foto' width='100px' height='100px'>";
                    echo "<br>";
                    echo "<p class='negrito'>$nome</p>";
                    echo "<br>";
                    echo "<p class='popo'>R$$preco</p>";
                    echo "<br>";
                    echo "$descricao";

                    echo "</div>";
                    echo "<hr>";
            }
                    echo "<br>";
            $i++;
        }
                echo "<form id='finalizar_pedido' action='finalizar_pedido.php' method='POST'>";
                echo "<input type='submit' value='Finalizar pedido'>";
                echo "</form>";
    } else {

        echo "Nenhum produto selecionado.";
    }
    ?>

</body>

</html>