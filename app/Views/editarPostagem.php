<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/editPostStyles.css?v=6">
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
            <form action="?rota=logout" method="POST">
                <button type="submit">SAIR</button>
            </form>
        </header>

    <main class="editPost-card">
        <form action="?rota=salvarEdicao&id=<?= (int)$post['id'] ?>" method="POST">
        <input name="titulo" type="text" value="<?= htmlspecialchars($post['titulo'], ENT_QUOTES, 'UTF-8') ?>">
        <textarea name="conteudo" ><?= htmlspecialchars($post['conteudo'], ENT_QUOTES, 'UTF-8') ?></textarea>
          <div class="btnActionsEdit">
        <button type="button" onclick="window.location.href='?rota=feed'">Voltar</button>
        <button type="submit" >Salvar</button>
    </div>
    </form>

    </main>

</body>
</html>