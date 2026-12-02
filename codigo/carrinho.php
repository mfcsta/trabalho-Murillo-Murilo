<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

if (isset($_POST['equipamento'])) {

    $equipamentos = $_POST['equipamento'];

    $i = 0;

    while ($i < count($equipamentos)) {

        $idequipamento = $equipamentos[$i];

        $sql = "SELECT * FROM equipamento WHERE idequipamento = '$idequipamento'";

        $resultado = mysqli_query($conexao, $sql);

        while ($dados = mysqli_fetch_array($resultado)) {

            $foto = $dados['foto'];
            $nome = $dados['nome'];
            $preco = $dados['preco'];
            $descricao = $dados['descricao'];

            echo "<div>";

            echo "<img src='imagens/$foto' width='100px' height='100px'>";
            echo "<br>";
            echo "$nome";
            echo "<br>";
            echo "$preco";
            echo "<br>";
            echo "$descricao";

            echo "</div>";
            echo "<hr>";

        }

        $i++;

    }

} else {

    echo "Nenhum produto selecionado.";

}

?>