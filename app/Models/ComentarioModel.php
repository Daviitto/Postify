<?php 

class ComentarioModel{
    private PDO $pdo;
    
    public function __construct()
    {
        require __DIR__ . '/../../config/conexao.php';
        $this->pdo = $pdo;
    }

    public function listarPorPostagem($idPostagem)
    {
        $sql = "SELECT
                    comentarios.id,
                    comentarios.comentario,
                    comentarios.data_criacao,
                    comentarios.usuario_id,
                    usuarios.nome AS autor
                FROM comentarios
                INNER JOIN usuarios
                    ON comentarios.usuario_id = usuarios.id
                WHERE comentarios.postagem_id = :id_postagem
                ORDER BY comentarios.data_criacao DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_postagem' => $idPostagem]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
}

?>