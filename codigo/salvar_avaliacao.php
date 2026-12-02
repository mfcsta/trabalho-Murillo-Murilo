<?php
require_once "verificar_sessao.php";

require_once "conexao.php";

$texto_avaliacao = $_POST['avalia'];
$idusuario_avaliacao = $_SESSION['idusuario'];
$idequipamento = $_POST['idequipamento'];

$sql = "INSERT INTO avaliacao (texto, idusuario, data_hora, idequipamento) VALUES ('$texto_avaliacao', $idusuario_avaliacao, NOW(), $idequipamento)";

mysqli_query($conexao, $sql);

header("Location: produtos.php");
