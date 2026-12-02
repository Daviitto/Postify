<?php

require_once __DIR__ . '/../config/conexao.php';

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email = :email";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'email' => $email
]); 

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);




if ($usuario && password_verify($senha, $usuario['senha'])) {

    session_start();

    $_SESSION['logado'] = true;
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];

    header('Location: ../dashPost.php');
    exit();

} else {

    header('Location: ../login.php?erro=1');
    exit();

}


?>
