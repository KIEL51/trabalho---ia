<?php
$host = "localhost";
$usuario = "root";      // seu usuário do MySQL
$senha = "";            // sua senha do MySQL
$banco = "escola";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>