# Postify

O **Postify** é uma aplicação web de comunidade em PHP com cadastro e autenticação de usuários, feed de publicações e comentários. O projeto utiliza MySQL, sessões PHP e uma estrutura inspirada no padrão MVC (Model-View-Controller).

## Funcionalidades

- Cadastro de usuários com validação de campos e confirmação de senha
- Validação de e-mail e bloqueio de contas com e-mail já cadastrado
- Armazenamento seguro de senha com `password_hash()` e `password_verify()`
- Login e logout usando sessões PHP
- Feed com todas as publicações, autor e data de criação
- Resumo automático do conteúdo no feed
- Criação de novas publicações
- Editor rico Summernote para títulos e conteúdos formatados
- Inserção de imagens no conteúdo das postagens
- Visualização completa de uma publicação
- Edição e exclusão apenas pelo autor da publicação
- Adição de comentários em publicações
- Listagem dos comentários com autor e data
- Exclusão de comentários pelo autor do comentário ou pelo autor da postagem
- Proteção de rotas administrativas por sessão
- Interface responsiva em português
- Sanitização do conteúdo HTML das publicações

## Últimas atualizações

- Interface de criação e edição de postagens com editor WYSIWYG Summernote.
- Suporte à inserção de imagens no conteúdo das publicações.
- Sanitização do conteúdo HTML exibido com HTMLPurifier.
- Exclusão de comentários pelo autor do comentário ou pelo autor da publicação.
- Melhorias de indentação e organização nas views e no controller.

## Tecnologias

- PHP
- MySQL/MariaDB
- PDO
- Composer
- HTML5
- CSS3
- Summernote
- jQuery
- HTMLPurifier
- Apache/XAMPP
- Sessões PHP

O HTMLPurifier é instalado com Composer. Summernote e jQuery são carregados por CDN.

## Estrutura do projeto

```
├── 📁 app
│   ├── 📁 Controllers
│   │   ├── 🐘 AuthController.php
│   │   └── 🐘 BlogController.php
│   ├── 📁 Models
│   │   ├── 🐘 ComentarioModel.php
│   │   ├── 🐘 PostagemModel.php
│   │   └── 🐘 UsuarioModel.php
│   └── 📁 Views
│       ├── 🐘 CriarPostagem.php
│       ├── 🐘 cadastro.php
│       ├── 🐘 editarPostagem.php
│       ├── 🐘 feed.php
│       ├── 🐘 login.php
│       └── 🐘 postagem.php
├── 📁 config
│   └── 🐘 conexao.php
├── 📁 public
│   ├── 📁 assets
│   │   └── 📁 css
│   │       ├── 🎨 cadastroStyles.css
│   │       ├── 🎨 dashstyles.css
│   │       ├── 🎨 editPostStyles.css
│   │       ├── 🎨 feedStyles.css
│   │       ├── 🎨 loginStyles.css
│   │       └── 🎨 postagemStyles.css
│   └── 🐘 index.php
└── 📝 README.md
```

### Componentes principais

- `public/index.php`: ponto de entrada da aplicação e roteador das URLs.
- `app/Controllers/`: contém as regras de login, cadastro, feed e publicações.
- `app/Models/`: realiza consultas ao banco por meio de PDO e consultas preparadas.
- `app/Views/`: contém as páginas e formulários da interface.
- `config/conexao.php`: configura a conexão com o banco MySQL.
- `public/assets/css/`: contém os estilos de cada tela.

## Banco de dados

Por padrão, a aplicação tenta se conectar ao banco `sistema-login`, com usuário `root` e senha vazia.

A configuração está em [config/conexao.php](/C:/xampp/htdocs/LoginCadastro/config/conexao.php).

Crie o banco e as tabelas no phpMyAdmin ou no MySQL executando:

```sql
CREATE DATABASE IF NOT EXISTS `sistema-login`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `sistema-login`;

CREATE TABLE usuarios (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    senha VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY usuarios_email_unique (email)
) ENGINE=InnoDB;

CREATE TABLE postagens (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titulo VARCHAR(255) NOT NULL,
    conteudo TEXT NOT NULL,
    usuario_id INT UNSIGNED NOT NULL,
    data_criacao TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_postagens_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE comentarios (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    postagem_id INT UNSIGNED NOT NULL,
    usuario_id INT UNSIGNED NOT NULL,
    comentario TEXT NOT NULL,
    data_criacao TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_comentarios_postagem
        FOREIGN KEY (postagem_id) REFERENCES postagens(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_comentarios_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;
```

Caso o banco já exista com uma estrutura própria, ajuste os nomes das tabelas e colunas no código, caso necessário.

## Como executar no XAMPP

### Pré-requisitos

- XAMPP para Windows
- Apache
- MySQL ou MariaDB
- PHP compatível com tipagem de propriedades e PDO
- Composer

### Instalação

1. Coloque o projeto na pasta:

   ```text
   C:\xampp\htdocs\LoginCadastro
   ```

2. Inicie **Apache** e **MySQL** no painel do XAMPP.

3. Crie o banco `sistema-login` e as três tabelas descritas acima.

4. Instale a dependência do HTMLPurifier:

   ```text
   composer install
   ```

5. Confirme os dados de conexão em `config/conexao.php`.

6. Acesse no navegador:

   ```text
   http://localhost/LoginCadastro/public/index.php
   ```

O projeto utiliza o parâmetro `rota` para selecionar cada tela. Exemplos:

| Página | URL |
|---|---|
| Login | `http://localhost/LoginCadastro/public/index.php?rota=login` |
| Cadastro | `http://localhost/LoginCadastro/public/index.php?rota=cadastro` |
| Feed | `http://localhost/LoginCadastro/public/index.php?rota=feed` |
| Criar postagem | `http://localhost/LoginCadastro/public/index.php?rota=criarPostagem` |
| Editar postagem | `http://localhost/LoginCadastro/public/index.php?rota=editarPostagem&id=1` |
| Visualizar postagem | `http://localhost/LoginCadastro/public/index.php?rota=postagem&id=1` |
| Excluir comentário (POST) | `http://localhost/LoginCadastro/public/index.php?rota=excluirComentario` |

## Fluxo de uso

1. Abra a tela de cadastro e informe nome, e-mail e senha.
2. Entre com o e-mail e a senha cadastrados.
3. Navegue pelo feed.
4. Use **Criar postagem** para publicar uma nova mensagem.
5. Apenas o autor pode editar ou excluir sua postagem.
6. Abra uma postagem para ler seu conteúdo e visualizar ou criar comentários.
7. Use o botão **SAIR** para encerrar a sessão.

## Segurança implementada

- Senhas são criptografadas com o algoritmo padrão da função `password_hash()`.
- Consultas ao banco usam instruções preparadas do PDO.
- Dados exibidos em HTML são escapados com `htmlspecialchars()`.
- O conteúdo das postagens é sanitizado com HTMLPurifier antes da exibição.
- HTMLPurifier permite formatação segura, links e imagens, incluindo URLs HTTP, HTTPS e data.
- Quebras de linha são convertidas em `<br>` com `nl2br()` antes da saída.
- IDs recebidos por requisição são validados com `FILTER_VALIDATE_INT`.
- Exclusão e edição de postagens exigem correspondência entre o ID da postagem e o usuário da sessão.
- A exclusão de comentários exige sessão autenticada e pode ser realizada pelo autor do comentário ou pelo autor da postagem.
- Operações sensíveis verificam o método HTTP e o estado da sessão.

## Organização MVC

O `AuthController` concentra login, cadastro e logout. Ele usa o `UsuarioModel` para buscar e criar usuários.

O `BlogController` controla o feed, a visualização, a criação, a edição e a exclusão de postagens. Ele utiliza os modelos `PostagemModel` e `ComentarioModel`.

Os modelos isolam as consultas SQL e as views recebem os dados já preparados pelo controller.

