<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .oi {
        background-color: #FCE8D0;
    }

    .jo {
        background-color: #F1C3B3;
    }
</style>

<body class="oi">
    <form action="salvar_usuario.php" method="post">
        Nome Usuario: <br>
        <input type="text" name="nome"> <br><br>
        Email: <br>
        <input type="text" name="email"> <br><br>
        Senha: <br>
        <input type="text" name="senha"> <br><br>

        <input class="jo" type="submit" value="Cadastrar">
    </form>
</body>

</html>