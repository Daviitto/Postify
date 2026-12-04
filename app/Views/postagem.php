<?php /** @var array $postagem */ ?>
<?php /** @var array $comentarios */ ?>
<?php /** @var int|null $usuarioId Variável fornecida pelo BlogController */ ?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="assets/css/postagemStyles.css">
        <title><?= htmlspecialchars($postagem['titulo'], ENT_QUOTES, 'UTF-8') ?> - Postify</title>
    </head>
    <body>
        <header>
            <span class="back-to-feed">
                <a href="?rota=feed">Voltar</a>
            </span>

            <h1 class="logo">
                <span class="logo-post">Post</span><span class="logo-ify">ify</span>
            </h1>
        </header>

        <div class="cardPost">
            <h1><?= htmlspecialchars($postagem['titulo'], ENT_QUOTES, 'UTF-8') ?></h1>

            <p>
                Publicado por:
                <?= htmlspecialchars($postagem['autor'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <?= date('d/m/Y \à\s H:i', strtotime($postagem['data_criacao'])) ?>
            </p>

            <hr>

            <p>
                <?= nl2br(htmlspecialchars($postagem['conteudo'], ENT_QUOTES, 'UTF-8')) ?>
            </p>
        </div>

        <section>
            <?php if ($usuarioId !== null): ?>
                <h2>Deixe seu comentário</h2>

                <form action="?rota=salvarComentario&id=<?= (int)$postagem['id'] ?>" method="POST">
                    <textarea
                        name="comentario"
                        placeholder="Escreva seu comentário..."
                        required
                    ></textarea>

                    <button type="submit">Comentar</button>
                </form>
            <?php else: ?>
                <p>Faça login para comentar nesta publicação.</p>
            <?php endif; ?>
        </section>

        <section class="comentarios">
            <h2>Comentários</h2>

            <?php if (count($comentarios) > 0): ?>
                <?php foreach ($comentarios as $comentario): ?>
                    <div class="comentario-card">
                        <h3>
                            <?= htmlspecialchars($comentario['autor'], ENT_QUOTES, 'UTF-8') ?>
                        </h3>

                        <p class="comentario-data">
                            <?= date('d/m/Y \à\s H:i', strtotime($comentario['data_criacao'])) ?>
                        </p>

                        <p>
                            <?= nl2br(htmlspecialchars($comentario['comentario'], ENT_QUOTES, 'UTF-8')) ?>
                        </p>

                        <?php if (
                            $usuarioId !== null &&
                            (
                                (int)$usuarioId === (int)$comentario['usuario_id'] ||
                                (int)$usuarioId === (int)$postagem['usuario_id']
                            )
                        ): ?>
                            <button
                                class="excluir-comentario"
                                data-comentario-id="<?= (int)$comentario['id'] ?>"
                            >
                                Excluir
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="sem-comentarios">Esta publicação ainda não possui comentários.</p>
            <?php endif; ?>
        </section>
    </body>
</html>