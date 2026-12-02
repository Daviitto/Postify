<?php 
require_once __DIR__ . '/../config/conexao.php';


$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$confirmarSenha = $_POST['confirmar_senha'];


if (empty($nome) || empty($email) || empty($senha) || empty($confirmarSenha)) {
echo "Preencha todos os campos.";
    exit();
}

if ($senha !== $confirmarSenha) {
    echo "As senhas não coincidem.";
    exit();
}

$sql = "SELECT id FROM usuarios WHERE email = :email";

$stmt = $pdo->prepare($sql);

$stmt->execute(['email' => $email]);

$usuarioExistente = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuarioExistente) {
    echo "Este e-mail já está cadastrado.";
    exit();
}


$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome, email, senha) 
VALUES (:nome, :email, :senha)";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'nome' => $nome,
        'email' => $email,
        'senha' => $senhaHash
    ]);
} catch (PDOException $e) {
    echo "Erro ao cadastrar o usuário.";
    exit();
}


header('Location: ../login.php');
exit();