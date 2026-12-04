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

    public function salvarComentario($comentario, $usuarioId, $postagemId)
    {
        $sql = "INSERT INTO comentarios (comentario, usuario_id, postagem_id, data_criacao) 
                VALUES (:comentario, :usuario_id, :postagem_id, NOW())";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'comentario' => $comentario,
            'usuario_id' => $usuarioId,
            'postagem_id' => $postagemId
        ]);
    }
    
    public function excluirComentario($idComentario, $usuarioId, $postagemId)
    {
        $sql = "DELETE FROM comentarios 
                WHERE id = :id_comentario 
                AND usuario_id = :usuario_id 
                AND postagem_id = :postagem_id";

                $stmt = $this->pdo->prepare($sql);
                return $stmt->execute([
                    'id_comentario' => $idComentario,
                    'usuario_id' => $usuarioId,
                    'postagem_id' => $postagemId
                ]);

    }
}

?>