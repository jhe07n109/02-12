<?php
require_once "db.php";
function selecionarTabela ($nomeDaTabela){
    global $conexao;
    $sql = "SELECT * FROM $nomeDaTabela";//pegando a tabela
    $resultado = $conexao -> query($sql);

    if ($resultado -> num_rows > 0){
        return $resultado;
    }
    else{
        echo "Tabela $nomeDaTabela nao encontrada ";
    }
}
function selecionarTabelaPeloID ($NomeDaTabela,$id){
    global $conexao;
    $sql = "SELECT * FROM $NomeDaTabela WHERE id = $id"; //pegando a tabele
    $resultado = $conexao -> query($sql);

    if ($resultado -> num_rows > 0 ){
        return $resultado;
    }
    else{
        echo "Tabela $nomeDaTabela nao encontrada";
    }
}
?>