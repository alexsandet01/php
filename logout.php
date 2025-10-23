<?php
// Inicia a sessão (necessário para poder destruí-la)
session_start();

// Limpa todas as variáveis da sessão (ex: $_SESSION['usuario_id'])
session_unset();

// Destrói a sessão no servidor.
session_destroy();

// Manda o usuário (agora deslogado) de volta para a página de login.
header('Location: index.php');
exit;
