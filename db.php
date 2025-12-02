<?php
$nomeServidor = "localhost";
$usuario= "root";
$senha="";
$nomeBancoDeDados= "senai";
$conexao =new mysqli($nomeServidor,$usuario,$senha,$nomeBancoDeDados);

if($conexao->connect_error){
    die("erro na conexao: " . $conexao->connect_error);
}
echo "conectado" . "<br>";
?>