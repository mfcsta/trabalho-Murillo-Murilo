<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .oie {
        background-color: #F3E0D2;
    }

    .bom {
        color: #A0233D;
        background-color: #F5D8A0;
    }
</style>

<body class="oie">
    <form action="verificar_login.php" method="post">
        Nome Usuario: <br>
        <input type="text" name="nome"> <br><br>
        Email: <br>
        <input type="text" name="email"> <br><br>
        Senha: <br>
        <input type="text" name="senha"> <br><br>

        <input class="bom" type="submit" value="Entrar">

    </form>
</body>

</html>