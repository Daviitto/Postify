<?php

require_once __DIR__ . '/../Models/PostagemModel.php';
require_once __DIR__ . '/../Models/ComentarioModel.php';
require_once __DIR__ . '/../Models/UsuarioModel.php';

class BlogController
{
    public function index()
    {
        $usuarioId = $_SESSION['usuario_id'] ?? null;

        $model = new PostagemModel();
        $postagens = $model->listarTodas();
        require_once __DIR__ . '/../Views/feed.php';
    }

    public function mostrarFormularioPostagem()
    {
        if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
            header('Location: ?rota=login');
            exit;
        }

        $erro = isset($_GET['erro']);
        $sucesso = isset($_GET['sucesso']);

        require_once __DIR__ . '/../Views/criarPostagem.php';
    }

    public function salvarPostagem()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?rota=criarPostagem');
            exit;
        }

        if (
            !isset($_SESSION['logado']) ||
            $_SESSION['logado'] !== true ||
            !isset($_SESSION['usuario_id'])
        ) {
            header('Location: ?rota=login');
            exit;
        }

        $titulo = trim($_POST['titulo'] ?? '');
        $conteudo = trim($_POST['conteudo'] ?? '');
        $usuarioId = $_SESSION['usuario_id'];

        if (empty($titulo) || empty($conteudo)) {
            header('Location: ?rota=criarPostagem&erro=1');
            exit;
        }

        $model = new PostagemModel();
        $model->criarPostagem($titulo, $conteudo, $usuarioId);

        header('Location: ?rota=feed&sucesso=1');
        exit;
    }

    public function excluirPostagem()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?rota=feed');
            exit;
        }

        if (
            !isset($_SESSION['logado']) ||
            $_SESSION['logado'] !== true ||
            !isset($_SESSION['usuario_id'])
        ) {
            header('Location: ?rota=login');
            exit;
        }

        $idPostagem = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

        if ($idPostagem === false || $idPostagem <= 0) {
            header('Location: ?rota=feed&erro=1');
            exit;
        }

        $usuarioId = $_SESSION['usuario_id'];

        $model = new PostagemModel();
        $model->excluirPostagem($idPostagem, $usuarioId);

        header('Location: ?rota=feed&sucesso=1');
        exit;
    }

    public function mostrarFormularioEdicao()
    {
        if (
            !isset($_SESSION['logado']) ||
            $_SESSION['logado'] !== true ||
            !isset($_SESSION['usuario_id'])
        ) {
            header('Location: ?rota=login');
            exit;
        }

        $idPostagem = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if ($idPostagem === false || $idPostagem <= 0) {
            header('Location: ?rota=feed&erro=1');
            exit;
        }

        $model = new PostagemModel();
        $post = $model->buscarPostagemDoUsuario(
            $idPostagem,
            $_SESSION['usuario_id']
        );

        if (!$post) {
            header('Location: ?rota=feed&erro=1');
            exit;
        }

        require_once __DIR__ . '/../Views/editarPostagem.php';
    }

    public function salvarEdicao()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?rota=feed');
            exit;
        }

        if (
            !isset($_SESSION['logado']) ||
            $_SESSION['logado'] !== true ||
            !isset($_SESSION['usuario_id'])
        ) {
            header('Location: ?rota=login');
            exit;
        }

        $idPostagem = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if ($idPostagem === false || $idPostagem <= 0) {
            header('Location: ?rota=feed&erro=1');
            exit;
        }

        $titulo = trim($_POST['titulo'] ?? '');
        $conteudo = trim($_POST['conteudo'] ?? '');

        if (empty($titulo) || empty($conteudo)) {
            header('Location: ?rota=editarPostagem&id=' . $idPostagem . '&erro=1');
            exit;
        }

        $model = new PostagemModel();
        $model->editarPostagem(
            $idPostagem,
            $titulo,
            $conteudo,
            $_SESSION['usuario_id']
        );

        header('Location: ?rota=feed');
        exit;
    }

    public function postagem()
    {
        $idPostagem = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if ($idPostagem === false || $idPostagem <= 0) {
            http_response_code(404);
            exit('Página não encontrada.');
        }

        $comentariosModel = new ComentarioModel();
        $comentarios = $comentariosModel->listarPorPostagem($idPostagem);
        $usuarioId = $_SESSION['usuario_id'] ?? null;

        $model = new PostagemModel();
        $postagem = $model->buscarPostagemPorId($idPostagem);

        if (!$postagem) {
            http_response_code(404);
            exit('Postagem não encontrada.');
        }

        $config = HTMLPurifier_Config::createDefault();
        $config->set(
            'HTML.Allowed',
            'p,br,b,strong,i,em,u,s,ul,ol,li,blockquote,h1,h2,h3,a[href|title],img[src|alt|width|height]'
        );
        $config->set('URI.AllowedSchemes', [
    'http' => true,
    'https' => true,
    'mailto' => true,
    'ftp' => true,
    'nntp' => true,
    'news' => true,
    'tel' => true,
    'data' => true,
]);
        $purifier = new HTMLPurifier($config);

        preg_match('~src="([^"]+)"~i', $postagem['conteudo'], $imagem);
        $src = $imagem[1] ?? '';

        $conteudoSeguro = $purifier->purify($postagem['conteudo']);
        require_once __DIR__ . '/../Views/postagem.php';
    }

    public function salvarComentario()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?rota=feed');
            exit;
        }

        if (
            !isset($_SESSION['logado']) ||
            $_SESSION['logado'] !== true ||
            !isset($_SESSION['usuario_id'])
        ) {
            header('Location: ?rota=login');
            exit;
        }
        $postagemId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if ($postagemId === false || $postagemId <= 0) {
            header('Location: ?rota=feed&erro=1');
            exit;
        }

        $comentario = trim($_POST['comentario'] ?? '');

        if ($comentario === '') {
            header('Location: ?rota=postagem&id=' . $postagemId . '&erro=1');
            exit;
        }

        $comentarioModel = new ComentarioModel();
        $comentarioModel->salvarComentario(
            $comentario,
            $_SESSION['usuario_id'],
            $postagemId
        );

        header('Location: ?rota=postagem&id=' . $postagemId . '&sucesso=1');
        exit;
    }

    public function excluirComentario()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?rota=feed');
            exit;
        }

        if (
            !isset($_SESSION['logado']) ||
            $_SESSION['logado'] !== true ||
            !isset($_SESSION['usuario_id'])
        ) {
            header('Location: ?rota=login');
            exit;
        }

        $idComentario = filter_var($_POST['id_comentario'] ?? null, FILTER_VALIDATE_INT);
        if ($idComentario === false || $idComentario <= 0) {
            header('Location: ?rota=feed&erro=1');
            exit;
        }

        $comentarioModel = new ComentarioModel();
        $comentarioModel->excluirComentario(
            $idComentario,
            $_SESSION['usuario_id'],
            $_POST['postagem_id']
        );
        header('Location: ?rota=feed&sucesso=1');
        exit;
    }
}
?>