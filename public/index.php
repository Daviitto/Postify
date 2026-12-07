<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/Controllers/BlogController.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';

$rota = $_GET['rota'] ?? 'login';

if ($rota === 'feed') {
    $controller = new BlogController();
    $controller->index();
} elseif ($rota === 'postagem') {
    $controller = new BlogController();
    $controller->postagem();
} elseif ($rota === 'login') {
    $controller = new AuthController();
    $controller->mostrarLogin();
} elseif ($rota === 'autenticar') {
    $controller = new AuthController();
    $controller->autenticar();
} elseif ($rota === 'cadastro') {
    $controller = new AuthController();
    $controller->mostrarCadastro();
} elseif ($rota === 'cadastrar') {
    $controller = new AuthController();
    $controller->cadastrar();
} elseif ($rota === 'logout') {
    $controller = new AuthController();
    $controller->logout();
} elseif ($rota === 'criarPostagem') {
    $controller = new BlogController();
    $controller->mostrarFormularioPostagem();
} elseif ($rota === 'salvarPostagem') {
    $controller = new BlogController();
    $controller->salvarPostagem();
} elseif ($rota === 'excluirPostagem') {
    $controller = new BlogController();
    $controller->excluirPostagem();
} elseif ($rota === 'editarPostagem') {
    $controller = new BlogController();
    $controller->mostrarFormularioEdicao();
} elseif ($rota === 'salvarEdicao') {
    $controller = new BlogController();
    $controller->salvarEdicao();
} elseif ($rota === 'salvarComentario') {
    $controller = new BlogController();
    $controller->salvarComentario();
} elseif ($rota === 'excluirComentario') {
    $controller = new BlogController();
    $controller->excluirComentario();
} else {
    http_response_code(404);
    echo 'Página não encontrada.';
}