<?php
require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        div {
            border-style: solid;
            padding: 10px;
        }

        .produtos {
            border-color: blue;
        }

        .produtos {
            border-color: black;
            margin: 10px;
        }

        .avaliacao {
            border-color: green;
        }

        .ko {
            background-color: #FFF6D6;
        }

        .go {
            color: #D2696b;
        }
    </style>
</head>

<body class="ko">
    <h2 class="go">Lista de produtos</h2>

    <div class="produtos">
        <?php
        require_once "conexao.php";

        $sql = "SELECT idequipamento, nome, descricao, preco, foto
        FROM equipamento
        WHERE idequipamento;";

        $resultados = mysqli_query($conexao, $sql);

        while ($linha = mysqli_fetch_array($resultados)) {
            $idequipamento = $linha['idequipamento'];
            $nome = $linha['nome'];
            $descricao = $linha['descricao'];
            $preco = $linha['preco'];
            $foto = $linha['foto'];

            echo "<div class='produtos'>";

            echo "<form method='POST' action='carrinho.php'>";


            echo "<input type='checkbox' name='equipamento[]' value='$idequipamento'>";

            echo "<div>";
            echo "<img src='imagens/$foto' width='100px' height='100px'>";
            echo "<br>";
            echo "$nome";
            echo "<br>";
            echo "$preco";
            echo "<br>";
            echo "$descricao";
            echo "</div>";




            $sql3 = "SELECT avaliacao.idavaliacao, avaliacao.texto, avaliacao.data_hora, usuario.idusuario, usuario.nome
            FROM avaliacao, usuario
            WHERE idequipamento = $idequipamento
            AND avaliacao.idusuario = avaliacao.idusuario
            ORDER BY avaliacao.idavaliacao ASC;";

            $avaliacao = mysqli_query($conexao, $sql3);

            if (mysqli_num_rows($avaliacao) == 0) {
                echo "<br>Esse produto não possui avaliacao.";
            } else {
                echo "<div class='avaliacao'>";
                // listar avaliacao aqui

                while ($avaliacao = mysqli_fetch_array($avaliacao)) {
                    $idusuario_avaliacao = $avaliacao['idusuario'];
                    $texto_avaliacao = $avaliacao['texto'];

                    echo "<div>";
                    echo $texto_avaliacao;
                    echo "</div>";
                }
        ?>
                <form action="salvar_avaliacao.php">
                    <input type="text" name="avalie">
                    <input type="submit" value="avaliar">
                </form>

        <?php
                echo "</div>";
            }
            echo "</div>";
        }

            echo "<br>";

            echo "<input type='submit' value='Enviar para o carrinho'>";

            echo "</form>";
        ?>
    </div>
</body>

</html>