<?php

// Define as credenciais para acessar o banco de dados MySQL
$host = "localhost";        // O endereço do servidor do banco de dados (geralmente "localhost")
$usuario = "root";          // O nome de usuário para o banco de dados (padrão "root")
$senha = "";                // A senha para o banco de dados (padrão em branco)
$banco = "sistema_veiculoss"; // O nome do banco de dados que você criou

// Tenta criar uma nova conexão com o banco de dados usando as credenciais acima
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica se houve algum erro durante a tentativa de conexão
if ($conn->connect_error) {
    // Se houver um erro, o script para de ser executado (die)
    // e exibe uma mensagem de erro.
    die("Erro na conexão: " . $conn->connect_error);
}
