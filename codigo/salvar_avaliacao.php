<?php
require_once "verificar_sessao.php";

session_start();
require_once "conexao.php";

$texto_avaliacao = $_POST['texto'];
$idusuario_avaliacao = $_SESSION['idusuario'];

$sql = "INSERT INTO avaliacao (texto, idusuario) VALUES ('$texto', $idusuario)";

mysqli_query($conexao, $sql);

header("Location: home.php");
?>