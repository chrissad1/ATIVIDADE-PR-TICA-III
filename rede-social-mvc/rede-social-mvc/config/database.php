<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "rede_social";

$conexao = new mysqli($host, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Erro de conexao: " . $conexao->connect_error);
}

$conexao->set_charset("utf8");
?>