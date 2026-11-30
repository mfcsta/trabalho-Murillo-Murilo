<?php
require_once "conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuario WHERE email = '$email' AND senha = '$senha'";

$resultado = mysqli_query($conexao, $sql);

$quantidade = mysqli_num_rows($resultado);

if ($quantidade == 1) {
    $usuario = mysqli_fetch_array($resultado);

    session_start();
    $_SESSION['idusuario'] = $usuario['idusuario'];
    $_SESSION['email'] = $usuario['email'];
    $_SESSION['senha'] = $usuario['senha'];

    header("Location: home.php");
}
else {
    header("Location: index.php");
}
?>