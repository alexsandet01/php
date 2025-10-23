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
$mensagem = '';

// Pega o ID que veio na URL (ex: editar.php?id=12)
// intval() garante que é um número.
$id = intval($_GET['id'] ?? 0);

// Busca no banco os dados DO VEÍCULO específico que queremos editar.
$veiculo = buscarVeiculo($id, $_SESSION['usuario_id'], $conn);

// Se $veiculo for falso (não encontrou ou não pertence ao usuário)...
if (!$veiculo) {
    // ...manda de volta para a lista.
    header('Location: listar.php');
    exit;
}

// Se o usuário enviou o formulário de edição...
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pega os novos dados do formulário
    $marca = $_POST['marca'] ?? '';
    $modelo = $_POST['modelo'] ?? '';
    $ano = intval($_POST['ano'] ?? 0);

    // Tenta editar o veículo usando a função.
    if (editarVeiculo($id, $_SESSION['usuario_id'], $marca, $modelo, $ano, $_FILES['imagem'] ?? null, $conn)) {
        $mensagem = 'Veículo atualizado com sucesso!';
        // IMPORTANTE: Após salvar, busca os dados de novo
        // para que o formulário mostre os dados 100% atualizados.
        $veiculo = buscarVeiculo($id, $_SESSION['usuario_id'], $conn);
    } else {
        $mensagem = 'Erro ao atualizar veículo.';
    }
}
?>
<!doctype html>

<body>
    <header class="topo"> Agência de Veículos Senac</header>
    <main class="container">
        <div class="card form-card">
            <h2>Editar Veículo</h2>
            <?php if ($mensagem): ?><p class="aviso"><?php echo htmlspecialchars($mensagem); ?></p><?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <label>Marca</label>
                <input type="text" name="marca" value="<?php echo htmlspecialchars($veiculo['marca']); ?>" required>

                <label>Modelo</label>
                <input type="text" name="modelo" value="<?php echo htmlspecialchars($veiculo['modelo']); ?>" required>

                <label>Ano</label>
                <input type="number" name="ano" value="<?php echo htmlspecialchars($veiculo['ano']); ?>" required min="1900" max="2100">

                <label>Imagem (deixe em branco para manter)</label>
                <input type="file" name="imagem" accept="image/*">

                <button type="submit">Salvar</button>
            </form>
            <p><a href="listar.php">Voltar à lista</a></p>
        </div>
    </main>
</body>

</html>