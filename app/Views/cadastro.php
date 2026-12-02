<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/cadastroStyles.css?v=2">
    <title>Cadastro - Postify</title>
</head>
<body>

    <span class="back-to-feed">
        <a href="?rota=login">Voltar</a>
    </span>

    <h1 class="logo">
        <span class="logo-post">Post</span><span class="logo-ify">ify</span>
    </h1>

    <div class="container">
        <h1>Cadastro de Usuário</h1>

        <?php if ($erro === '1'): ?>
            <p>Preencha todos os campos.</p>
        <?php elseif ($erro === '2'): ?>
            <p>As senhas não coincidem.</p>
        <?php elseif ($erro === '3'): ?>
            <p>Este e-mail já está cadastrado.</p>
        <?php endif; ?>

        <form action="?rota=cadastrar" method="POST">
            <div class="input-container">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>

                <label for="confirmar_senha">Confirmar Senha:</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha" required>

                <button type="submit">Cadastrar</button>
            </div>
        </form>
    </div>
</body>
</html>