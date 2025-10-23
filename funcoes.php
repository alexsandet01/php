<?php

// Inclui o arquivo de conexão. Agora, qualquer função aqui dentro
// pode usar a variável $conn para falar com o banco de dados.
require_once 'conexao.php';


// --- FUNÇÃO PARA CADASTRAR UM NOVO USUÁRIO ---
function cadastrarUsuario($nome, $email, $senha, $conn)
{

    // NUNCA salve senhas como texto puro!
    // Esta função "embaralha" a senha de forma segura.
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // Prepara uma instrução SQL para inserir dados.
    // Os "?" são marcadores de posição (placeholders) para segurança.
    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");

    // Substitui os "?" pelos valores reais de forma segura.
    // "sss" significa que as três variáveis são Strings (texto).
    $stmt->bind_param("sss", $nome, $email, $senhaHash);

    // Executa a instrução no banco de dados e retorna true (sucesso) ou false (falha).
    return $stmt->execute();
}


// --- FUNÇÃO PARA FAZER O LOGIN DE UM USUÁRIO ---
function fazerLogin($email, $senha, $conn)
{

    // Prepara um SQL para "buscar" (SELECT) um usuário pelo email.
    $stmt = $conn->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email); // Substitui o "?" pelo email.
    $stmt->execute(); // Executa a busca.
    $result = $stmt->get_result(); // Pega os resultados da busca.
    $usuario = $result->fetch_assoc(); // Converte o resultado em um array.

    // Verifica duas coisas:
    // 1. $usuario: Encontramos um usuário com esse email?
    // 2. password_verify: A senha digitada ($senha) bate com a senha embaralhada ($usuario['senha'])
    //    que está no banco de dados?
    if ($usuario && password_verify($senha, $usuario['senha'])) {

        // Se as duas coisas forem verdadeiras, "lembramos" do usuário.
        // Guardamos o ID e o nome dele na "sessão" do navegador.
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        return true; // Login bem-sucedido.
    }
    return false; // Login falhou.
}


// --- FUNÇÃO PARA CADASTRAR UM NOVO VEÍCULO ---
function cadastrarVeiculo($usuario_id, $marca, $modelo, $ano, $imagemFile, $conn)
{

    // Se a imagem não foi enviada ou deu erro no upload, falhamos.
    if (!isset($imagemFile) || $imagemFile['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    // Define quais tipos de imagem são permitidos.
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    // Se o tipo do arquivo enviado NÃO ESTÁ na lista, falhamos.
    if (!in_array($imagemFile['type'], $allowed)) {
        return false;
    }

    // Define o nome da pasta onde as imagens serão salvas.
    $pasta = "uploads/";
    // Se a pasta "uploads/" não existe, ela é criada.
    if (!is_dir($pasta)) mkdir($pasta, 0755, true);

    // Pega a extensão do arquivo (ex: ".jpg" ou ".png").
    $ext = pathinfo($imagemFile['name'], PATHINFO_EXTENSION);

    // Cria um nome de arquivo único para evitar que uma imagem
    // substitua outra com o mesmo nome.
    // Ex: "16788865_a3f9b1.jpg"
    $nomeImagem = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $caminho = $pasta . $nomeImagem; // O caminho completo (ex: "uploads/16788865_a3f9b1.jpg")

    // Tenta mover o arquivo temporário (do upload) para a pasta "uploads/".
    if (move_uploaded_file($imagemFile['tmp_name'], $caminho)) {

        // Se o arquivo foi movido com sucesso, salvamos no banco de dados.
        $stmt = $conn->prepare("INSERT INTO veiculos (usuario_id, marca, modelo, ano, imagem) VALUES (?, ?, ?, ?, ?)");
        // "issis" = integer, string, string, integer, string
        $stmt->bind_param("issis", $usuario_id, $marca, $modelo, $ano, $nomeImagem);
        return $stmt->execute(); // Retorna true se salvou no banco.
    }
    return false; // Falhou ao mover o arquivo.
}


// --- FUNÇÃO PARA LISTAR TODOS OS VEÍCULOS DE UM USUÁRIO ---
function listarVeiculos($usuario_id, $conn)
{

    // Prepara um SQL para buscar todos os veículos ONDE o 'usuario_id'
    // for igual ao do usuário que está logado.
    // ORDER BY... = Mais novos primeiro.
    $stmt = $conn->prepare("SELECT * FROM veiculos WHERE usuario_id = ? ORDER BY criado_em DESC");
    $stmt->bind_param("i", $usuario_id); // "i" = integer
    $stmt->execute();
    $result = $stmt->get_result();

    // Retorna todos os veículos encontrados como um grande array.
    return $result->fetch_all(MYSQLI_ASSOC);
}


// --- FUNÇÃO PARA BUSCAR UM ÚNICO VEÍCULO ---
function buscarVeiculo($id, $usuario_id, $conn)
{
    // Prepara um SQL para buscar um veículo pelo seu ID E pelo ID do usuário.
    // Isso é uma checagem de segurança: impede que o usuário A
    // veja ou edite um veículo do usuário B.
    $stmt = $conn->prepare("SELECT * FROM veiculos WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id, $usuario_id); // "ii" = integer, integer
    $stmt->execute();
    $res = $stmt->get_result();

    // Retorna o veículo encontrado (ou null se não achou).
    return $res->fetch_assoc();
}


// --- FUNÇÃO PARA EDITAR UM VEÍCULO ---
function editarVeiculo($id, $usuario_id, $marca, $modelo, $ano, $imagemFile, $conn)
{
    // Primeiro, busca o veículo no banco para ter os dados atuais.
    $veiculo = buscarVeiculo($id, $usuario_id, $conn);
    // Se não encontrou o veículo, falha.
    if (!$veiculo) return false;

    // Pega o nome da imagem *antiga* que já está salva.
    $nomeImagem = $veiculo['imagem'];

    // Verifica se o usuário enviou uma *nova* imagem.
    if ($imagemFile && $imagemFile['error'] === UPLOAD_ERR_OK) {
        // Valida o tipo da nova imagem (jpg, png, etc.)
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($imagemFile['type'], $allowed)) {
            return false;
        }

        // Define a pasta e cria um nome único para a *nova* imagem.
        $pasta = "uploads/";
        $ext = pathinfo($imagemFile['name'], PATHINFO_EXTENSION);
        $novoNome = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $caminho = $pasta . $novoNome;

        // Tenta mover a *nova* imagem para a pasta.
        if (move_uploaded_file($imagemFile['tmp_name'], $caminho)) {

            // Se a imagem antiga existia...
            if (!empty($nomeImagem) && file_exists($pasta . $nomeImagem)) {
                // ...deleta a imagem antiga para não ocupar espaço.
                @unlink($pasta . $nomeImagem); // O "@" ignora erros (caso o arquivo não exista).
            }

            // Define que o nome da imagem a ser salva no banco é o da *nova* imagem.
            $nomeImagem = $novoNome;
        }
    } // Se o usuário não enviou uma nova imagem, $nomeImagem continua sendo o da imagem antiga.

    // Prepara um SQL para "ATUALIZAR" (UPDATE) o veículo.
    $stmt = $conn->prepare("UPDATE veiculos SET marca = ?, modelo = ?, ano = ?, imagem = ? WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ssisii", $marca, $modelo, $ano, $nomeImagem, $id, $usuario_id);
    return $stmt->execute(); // Executa e retorna true/false.
}


// --- FUNÇÃO PARA REMOVER UM VEÍCULO ---
function removerVeiculo($id, $usuario_id, $conn)
{

    // Busca o veículo (precisamos do nome da imagem para apagá-la).
    $veiculo = buscarVeiculo($id, $usuario_id, $conn);
    if (!$veiculo) return false; // Se não achou, falha.

    // Se o veículo tinha uma imagem e o arquivo existe...
    if (!empty($veiculo['imagem']) && file_exists('uploads/' . $veiculo['imagem'])) {
        // ...deleta o arquivo da imagem da pasta "uploads/".
        @unlink('uploads/' . $veiculo['imagem']);
    }

    // Prepara um SQL para "DELETAR" (DELETE) o registro do banco.
    $stmt = $conn->prepare("DELETE FROM veiculos WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id, $usuario_id);
    return $stmt->execute(); // Executa e retorna true/false.
}
