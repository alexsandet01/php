<?php

// Inclui a conexão e as funções.
require_once 'conexao.php';
require_once 'funcoes.php';

// Inicia a sessão para "lembrar" do usuário.
session_start();

// --- VERIFICAÇÃO DE SEGURANÇA (GUARDA) ---
// Se a variável 'usuario_id' NÃO EXISTE na sessão,
// significa que o usuário não está logado.
if (!isset($_SESSION['usuario_id'])) {
    // Manda ele de volta para a página de login.
    header('Location: index.php');
    exit;
}
// ------------------------------------------

// Se o script chegou até aqui, o usuário está logado.
// Usamos a função para buscar no banco todos os veículos
// que pertencem a este usuário (usando o ID da sessão).
$veiculos = listarVeiculos($_SESSION['usuario_id'], $conn);

?>

<!doctype html>
<html lang="pt-BR">

<body>

    <header class="topo"> Agência de Veículos Senac</header>

    <main class="container">
        <div class="top-actions">
            <h2>Meus Veículos</h2>
            <div>
                <a class="btn" href="cadastrar.php">+ Novo</a>

                <a class="btn outline" href="logout.php">
                    Sair (<?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>)
                </a>
            </div>
        </div>

        <div class="grid-cards">

            <?php if (empty($veiculos)): ?>
                <p class="aviso">Nenhum veículo cadastrado.</p>
            <?php endif; ?>

            <?php foreach ($veiculos as $v): ?>
                <div class="card-veiculo">

                    <?php if (!empty($v['imagem']) && file_exists('uploads/' . $v['imagem'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($v['imagem']); ?>" alt="Imagem do veículo">
                    <?php else: ?>
                        <div class="placeholder">Sem imagem</div>
                    <?php endif; ?>

                    <div class="card-body">
                        <h3><?php echo htmlspecialchars($v['marca'] . ' ' . $v['modelo']); ?></h3>
                        <p>Ano: <?php echo htmlspecialchars($v['ano']); ?></p>

                        <div class="card-actions">
                            <a class="btn small" href="editar.php?id=<?php echo $v['id']; ?>">Editar</a>

                            <a class="btn small danger"
                                href="remover.php?id=<?php echo $v['id']; ?>"
                                onclick="return confirm('Remover este veículo?')">
                                Remover
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>

</html>