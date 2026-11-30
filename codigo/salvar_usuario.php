<?php
$nome = $_POST["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];

$sql = "INSERT INTO usuario (nome, email, senha) VALUES ('$nome', '$email', '$senha')";

require_once "conexao.php";
mysqli_query($conexao, $sql);
header("Location: index.php");
?>