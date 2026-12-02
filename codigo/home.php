<?php
    require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .oloco {
    display: inline-block;
    padding: 10px 20px;
    border: 2px solid #333;
    border-radius: 8px;
    background-color: #f2f2f2;
    color: #333;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    background-color: #D8B287;
    color: #780D16;
    }
    .wow {
        background-color: #F2E4D1;
    }
</style>
<body class="wow">
    <a class="oloco" href="produtos.php">produtos</a> <br>
    <a class="oloco" href="deslogar.php">Sair...</a>
</body>
</html>