<?php

// Inicia a sessão. Isso é necessário em TODA página
// que precise "lembrar" se o usuário está logado.
session_start();

// Inclui a conexão e as funções.
require_once 'conexao.php';
require_once 'funcoes.php';

// Inicializa uma variável de erro (começa vazia).
$erro = '';

// Verifica se o usuário enviou o formulário (método POST)
// E se o campo "acao" (que é um campo escondido) tem o valor "login".
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'login') {

    // Pega o email e a senha que o usuário digitou no formulário.
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // Tenta fazer o login usando a função que criamos.
    if (fazerLogin($email, $senha, $conn)) {

        // SUCESSO! Redireciona o usuário para a página "listar.php".
        header('Location: listar.php');
        exit; // Para o script imediatamente após o redirecionamento.
    } else {

        // FALHA! Define a mensagem de erro.
        $erro = 'E-mail ou senha incorretos.';
    }
}
?>

<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>CRUDPHP_Senac - Login</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
    <header class="topo"> Agência de Veículos Senac</header>
    <main class="container">
        <div class="card form-card">
            <h2>Entrar</h2>

            <?php if ($erro): ?>
                <p class="aviso"><?php echo htmlspecialchars($erro); ?></p>
            <?php endif; ?>

            <form method="POST">

                <input type="hidden" name="acao" value="login">

                <label>Email</label>
                <input type="email" name="email" required>

                <label>Senha</label>
                <input type="password" name="senha" required>

                <button type="submit">Entrar</button>
            </form>

            <p>Não tem conta? <a href="registro.php">Cadastre-se</a></p>
        </div>
    </main>
</body>

</html>