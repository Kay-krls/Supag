<?php
// Arquivo: conexao.php

$host = "localhost";      // Endereço do servidor
$usuario = "root";        // Usuário do banco
$senha = "";              // Senha do banco
$banco = "supa";     // Nome do banco de dados

// Criando a conexão
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verificando se a conexão foi bem-sucedida
if ($conn -> connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

?>