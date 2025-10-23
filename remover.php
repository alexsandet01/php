<?php

// Inclui conexão e funções
require_once 'conexao.php';
require_once 'funcoes.php';
// Inicia a sessão
session_start();
// "Guarda" de segurança
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

// Pega o ID da URL (ex: remover.php?id=12)
$id = intval($_GET['id'] ?? 0);

// Chama a função para remover o veículo (ela cuida de apagar
// o registro do banco E o arquivo da imagem).
removerVeiculo($id, $_SESSION['usuario_id'], $conn);

// Após remover, manda o usuário de volta para a lista.
header('Location: listar.php');
exit;
