<?php

class UsuarioModel {
    private PDO $pdo;

    public function __construct() {
        require __DIR__ . '/../../config/conexao.php';
        $this->pdo = $pdo;
    }

    public function buscarPorEmail($email) {
        $sql = "SELECT id, nome, email, senha FROM usuarios WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function criarUsuario($nome,$email,$senhaHash)
{
   $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
   $stmt = $this->pdo->prepare($sql);
   $stmt->execute([
       'nome' => $nome,
       'email' => $email,
       'senha' => $senhaHash
   ]);
   return $this->pdo->lastInsertId();
}



}
?>