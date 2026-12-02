
<?php

session_start();
require_once '../config/conexao.php';


// Verifica se o usuário está logado
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: ../login.php');
    exit();
}

// Recebe os dados do formulário
$titulo = trim($_POST['titulo'] ?? '');
$conteudo = trim($_POST['conteudo'] ?? '');

// O ID do autor vem da sessão
$usuario_id = $_SESSION['usuario_id'];


// Verifica se os campos foram preenchidos
if(empty($titulo) || empty($conteudo)) {
    header('Location: ../dashPost.php?erro=1');
    exit;
}

// Insere a postagem no banco
$sql = "INSERT INTO postagens (titulo, conteudo, usuario_id) VALUES (:titulo, :conteudo, :usuario_id)";
$stmt = $pdo->prepare($sql);

$stmt->execute([
    'titulo' => $titulo,
    'conteudo' => $conteudo,
    'usuario_id' => $usuario_id
]);

// Redireciona após salvar
header('Location: /LoginCadastro/feed.php?sucesso=1');
exit;