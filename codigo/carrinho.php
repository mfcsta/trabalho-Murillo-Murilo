<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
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
    <h2>Seu Carrinho</h2>

    <?php
    if (isset($_POST['equipamento']) && !empty($_POST['equipamento'])) {
        $equipamentos = $_POST['equipamento'];
        
        echo "<form action='finalizar_pedido.php' method='POST'>";
        
        foreach ($equipamentos as $idequipamento) {
            $sql = "SELECT * FROM equipamento WHERE idequipamento = '$idequipamento'";
            $resultado = mysqli_query($conexao, $sql);
            
            while ($dados = mysqli_fetch_array($resultado)) {
                $foto = $dados['foto'];
                $nome = $dados['nome'];
                $preco = $dados['preco'];
                $descricao = $dados['descricao'];

                echo "<div class='produtos'>";

                echo "<input type='checkbox' name='equipamento[]' value='$idequipamento' checked>";
                echo "<img src='imagens/$foto' width='100px' height='100px'><br>";
                echo "<p class='negrito'>$nome</p><br>";
                echo "<p class='popo'>R$$preco</p><br>";
                echo "$descricao";
                echo "</div>";
                echo "<hr>";
            }
        }
        
        echo "<input type='submit' value='Finalizar pedido'>";
        echo "</form>";
        
    } else {
        echo "<p>Nenhum produto selecionado ou carrinho vazio.</p>";
    }
    ?>

</body>

</html>