<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/feedStyles.css?v=5">
    <title>Postify</title>
</head>
<body>
    <header>
        <div class="header-content">
            <h1 class="logo">
                <span class="logo-post">Post</span><span class="logo-ify">ify</span>
            </h1>
            <h4>Uma identidade simples, moderna e tecnológica</h4>
        </div>
        <form action="">
            <h3><a class="create-post-link" href="?rota=criarPostagem">Criar postagem</a></h3>
        </form>
        <form action="?rota=logout" method="POST">
            <button type="submit">SAIR</button>
        </form>
    </header>

    <main class="feed">
        <?php foreach ($postagens as $postagem): ?>
            <?php
                $texto = html_entity_decode(
                    strip_tags($postagem['conteudo']),
                    ENT_QUOTES | ENT_HTML5,
                    'UTF-8'
                );
                $texto = preg_replace('/\s+/u', ' ', $texto);

                preg_match('/^.{0,220}/us', $texto, $trecho);
                $resumo = $trecho[0] ?? '';

                if (mb_strlen($texto, 'UTF-8') > mb_strlen($resumo, 'UTF-8')) {
                    $resumo = rtrim($resumo) . '...';
                }
            ?>
            <div class="cardPost">
                <article class="post-card">
                    <div class="cardPost-header">
                        <h2><?= htmlspecialchars($postagem['titulo'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <?php if ((int)$usuarioId === (int)$postagem['usuario_id']): ?>
                            <div class="cardPost-actions">
                                <a href="?rota=editarPostagem&id=<?= (int)$postagem['id'] ?>" class="edit-link">
                                    <span>Editar</span>
                                </a>
                                <form method="POST" action="?rota=excluirPostagem" onsubmit="return confirm('Tem certeza que deseja excluir esta postagem?');">
                                    <input type="hidden" name="id" value="<?= (int)$postagem['id'] ?>">
                                    <button type="submit"><span>Excluir</span></button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>

                    <p class="autor">
                        Publicado por:
                        <?= htmlspecialchars($postagem['autor'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p class="data">
                        <?= date('d/m/Y \à\s H:i', strtotime($postagem['data_criacao'])) ?>
                    </p>

                    <hr class="post-divider">

                    <p>
                        <?= nl2br(htmlspecialchars($resumo, ENT_QUOTES, 'UTF-8')) ?>
                    </p>
                    <a href="?rota=postagem&id=<?= (int)$postagem['id'] ?>" class="read-more-link">
                        Ler postagem
                    </a>
                </article>
            </div>
        <?php endforeach; ?>
    </main>
</body>
</html>