<?php 
session_start();

require_once '../config/conexao.php';

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: login.php');
    exit();
}

$postagem_id = $_GET['id'] ?? null;
$comentario = trim($_POST['comentario'] ?? '');

$usuario_id = $_SESSION['usuario_id'];


if (
    filter_var($postagem_id, FILTER_VALIDATE_INT) === false ||
    $postagem_id <= 0 ||
    $comentario === ''
) {
    die("Dados inválidos.");
}

$sql = "INSERT INTO comentarios (postagem_id, usuario_id, comentario) VALUES (:postagem_id, :usuario_id, :comentario)";
$stmt = $pdo->prepare($sql);

$stmt->execute([
    'postagem_id' => $postagem_id,
    'usuario_id' => $usuario_id,
    'comentario' => $comentario
]);

header('Location: ../postagem.php?id=' . $postagem_id);

?>