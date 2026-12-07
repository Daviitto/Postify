
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - postagens</title>
    <link rel="stylesheet" href="assets/css/dashstyles.css?v=4">
    <link
        href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css"
        rel="stylesheet"
    >
</head>
<body>
    <header>
        <h1 class="logo">
            <span class="logo-post">Post</span><span class="logo-ify">ify</span>
        </h1>
        <h4>Uma identidade simples, moderna e tecnológica</h4>
    </header>

    <h3 class="pageTitle"><a href="?rota=feed">Feed de postagens</a></h3>

    <div class="container">
        <form class="form" action="?rota=salvarPostagem" method="POST">
            <h1 class="form-title">Criar nova postagem</h1>

            <?php if ($erro): ?>
                <p class="error">Por favor, preencha todos os campos.</p>
            <?php endif; ?>

            <?php if ($sucesso): ?>
                <p class="success">Postagem criada com sucesso!</p>
            <?php endif; ?>

            <label for="titulo" class="label">Título</label>
            <input
                id="titulo"
                class="form-input"
                type="text"
                name="titulo"
                placeholder="Digite o título da postagem"
                required
            >

            <label for="conteudo" class="label">Conteúdo</label>
            <textarea
                id="conteudo"
                class="form-input"
                name="conteudo"
                placeholder="Digite o conteúdo da postagem"
            ></textarea>

            <button class="button" type="submit">Postar</button>
        </form>
    </div>

    <form action="?rota=logout" method="POST">
        <button type="submit">SAIR</button>
    </form>

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>

    <script>
        $('#conteudo').summernote({
            height: 300,
            dialogsInBody: true
     });
    </script>
</body>
</html>
