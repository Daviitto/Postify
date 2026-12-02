<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/loginStyles.css?v=2">    



    <title>Login - Postify</title>
</head>
<body>

     <h1 class="logo"><span class="logo-post">Post</span><span class="logo-ify">ify</span></h1>
     <div class="container">
        
     <h1>Login</h1>

        <?php if ($erro !== null): ?>
         <p class="error">Email ou senha incorretos.</p>
        <?php endif; ?>

          

        <form class="form" action="?rota=autenticar" method="POST">
            <div class="input-container">
                <input type="email" name="email" placeholder="Digite seu email">
                <input type="password" name="senha" placeholder="Sua senha">
                <button type="submit">Entrar</button>
                <a href="?rota=cadastro">Não tem conta? Cadastre-se</a>
            </div>
        </form>

    </div>
    
    
</body>
</html>