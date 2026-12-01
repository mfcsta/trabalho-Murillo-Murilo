<?php
$nome = $_POST["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];

$senha_nova = password_hash($senha, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuario (nome, email, senha) VALUES ('$nome', '$email', '$senha_nova')";


require_once "conexao.php";

mysqli_query($conexao, $sql);

header("Location: index.php");
?>