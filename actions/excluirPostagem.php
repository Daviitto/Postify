<?php 
require_once '../config/conexao.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] != 'POST') { 
exit('Acesso inválido.');}

if (!isset($_SESSION['usuario_id'])) {
    exit('Acesso negado. Usuário não autenticado.');
}


$idPostagem = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($idPostagem === false || $idPostagem <= 0) {
    exit('ID de postagem inválido.');
}

$sql = "DELETE FROM postagens WHERE id = :id_postagem AND usuario_id = :id_usuario";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id_postagem' => $idPostagem, 'id_usuario' => $_SESSION['usuario_id']]);
header('Location: ../feed.php');
exit();

?>