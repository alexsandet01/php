<?php

// Inclui conexão e funções
require_once 'conexao.php';
require_once 'funcoes.php';

// Inicia a sessão
session_start();

// "Guarda" de segurança: se não está logado, volta para o index.
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

// Inicializa a mensagem
$mensagem = '';

// Verifica se o formulário foi enviado (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Pega os dados do formulário
    $marca = $_POST['marca'] ?? '';
    $modelo = $_POST['modelo'] ?? '';
    $ano = intval($_POST['ano'] ?? 0); // intval garante que é um número

    // Tenta cadastrar o veículo usando a função.
    // Passamos o ID do usuário (da sessão), os dados do formulário,
    // e o arquivo de imagem (que está na variável especial $_FILES).
    if (cadastrarVeiculo($_SESSION['usuario_id'], $marca, $modelo, $ano, $_FILES['imagem'] ?? null, $conn)) {

        $mensagem = 'Veículo cadastrado com sucesso!';
    } else {

        $mensagem = 'Erro ao cadastrar veículo. Verifique a imagem (jpg, png, gif, webp).';
    }
}
?>
<!doctype html>

<body>
    <header class="topo"> Agência de Veículos Senac</header>
    <main class="container">
        <div class="card form-card">
            <h2>Cadastrar Veículo</h2>

            <?php if ($mensagem): ?>
                <p class="aviso"><?php echo htmlspecialchars($mensagem); ?></p>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <label>Marca</label>
                <input type="text" name="marca" required>

                <label>Modelo</label>
                <input type="text" name="modelo" required>

                <label>Ano</label>
                <input type="number" name="ano" required min="1900" max="2100">

                <label>Imagem do veículo</label>
                <input type="file" name="imagem" accept="image/*" required>

                <button type="submit">Cadastrar</button>
            </form>

            <p>
                <a href="listar.php">Voltar à lista</a> •
                <a href="logout.php">Sair</a>
            </p>
        </div>
    </main>
</body>

</html>