<?php
if (isset($_POST['valor'])) {
    $valor = $_POST['valor'];
} else {
    $valor = "";
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de produtos</title>
    <style>
        div {
            border-style: solid;
            margin-top: 5px;
            margin-bottom: 5px;
            width: 240px;
            background-color: #f2e3aaff;
        }

        body {
            background-color: #FFF6D6;
        }

        .hum {
            color: blue;
        }

        h2 {
            color: #7b661bff;
        }

        .humm {
            color: #D2696b;
        }
    </style>
</head>

<body>
    <h2>Pesquisa de Produtos</h2>

    <form action="pesquisar_produto.php" method="post">
        Nome ou descrição: <br>
        <input type="text" name="valor" value="<?php echo $valor; ?>">
        <br><br>
        <input type="submit" value="Pesquisar">

        <br><br>
        <a href="produtos.php" class="humm">Voltar...</a>
    </form>

    <?php
    if (isset($_POST['valor'])) {
        if ($_POST['valor'] != "") {
            $valor = $_POST['valor'];
            $valor = "%" . $valor . "%";

            require_once "conexao.php";

            // SELECT * FROM usuario WHERE nome LIKE "%z%" OR apelido LIKE "%z%";
            $sql = "SELECT * FROM equipamento WHERE nome LIKE ?";
            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param($comando, "s", $valor);

            mysqli_stmt_execute($comando);
            $produtos = mysqli_stmt_get_result($comando);

            while ($produto = mysqli_fetch_array($produtos)) {

    ?>
                <div>
                    <p>Nome: <?php echo $produto['nome']; ?></p>
                    <p class="hum">Preço: <?php echo $produto['preco']; ?></p>
                    <p>Descrição: <?php echo $produto['descricao']; ?></p>
                    <p>Foto: <?php echo "<img src='imagens/{$produto['foto']}' width='100px' height='100px'>"; ?></p>

                </div>
            <?php
            }
        } else {
            ?>
            <p>Digite algo para pesquisar</p>
        <?php
        }
    } else {
        $valor = "";
        ?>
        <p>Digite algo para pesquisar</p>
    <?php
    }
    ?>
</body>

</html>