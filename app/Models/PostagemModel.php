<?php

class PostagemModel
{
	private PDO $pdo;
    
    public function __construct()
    {
        require __DIR__ . '/../../config/conexao.php';
        $this->pdo = $pdo;
    }

    public function listarTodas()
    {
       $sql = "SELECT
            postagens.id,
            postagens.titulo,
            postagens.conteudo,
            postagens.data_criacao,
            postagens.usuario_id,
            usuarios.nome AS autor
        FROM postagens
        INNER JOIN usuarios
            ON postagens.usuario_id = usuarios.id
        ORDER BY postagens.data_criacao DESC";

$stmt = $this->pdo->query($sql);
return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function criarPostagem($titulo, $conteudo, $usuarioId)
{
    $sql = "INSERT INTO postagens (titulo, conteudo, usuario_id)
            VALUES (:titulo, :conteudo, :usuario_id)";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
        'titulo' => $titulo,
        'conteudo' => $conteudo,
        'usuario_id' => $usuarioId
    ]);
}

 public function excluirPostagem($idPostagem, $usuarioId) {
    
        $sql = "DELETE FROM postagens WHERE id = :id_postagem AND usuario_id = :id_usuario";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id_postagem' => $idPostagem, 'id_usuario' => $usuarioId]);
    }


   public function buscarPostagemDoUsuario($id, $usuarioId)
{
    $sql = "SELECT id, titulo, conteudo, usuario_id
            FROM postagens
            WHERE id = :id AND usuario_id = :usuario_id";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        'id' => $id,
        'usuario_id' => $usuarioId

        
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function editarPostagem($id, $titulo, $conteudo, $usuarioId)
{
    $sql = "UPDATE postagens
            SET titulo = :titulo, conteudo = :conteudo
            WHERE id = :id AND usuario_id = :usuario_id";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
        'titulo' => $titulo,
        'conteudo' => $conteudo,
        'id' => $id,
        'usuario_id' => $usuarioId
    ]);
}

public function buscarPostagemPorId($id)
{
    $sql = "SELECT
                postagens.id,
                postagens.titulo,
                postagens.conteudo,
                postagens.data_criacao,
                postagens.usuario_id,
                usuarios.nome AS autor
            FROM postagens
            INNER JOIN usuarios ON postagens.usuario_id = usuarios.id
            WHERE postagens.id = :id";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
    
 
}

}

?>