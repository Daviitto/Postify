<?php

require_once __DIR__ . '/../Models/UsuarioModel.php';

class AuthController
{
    private UsuarioModel $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    public function mostrarLogin()
    {
        $erro = $_GET['erro'] ?? null;
        require_once __DIR__ . '/../Views/login.php';
    }

    public function mostrarCadastro()
    {
        $erro = $_GET['erro'] ?? null;
        require_once __DIR__ . '/../Views/cadastro.php';
    }

    public function login($email, $senha)
    {
        $usuario = $this->usuarioModel->buscarPorEmail($email);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return $usuario;
        }

        return false;
    }

    public function cadastrar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?rota=cadastro');
            exit;
        }

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $confirmarSenha = $_POST['confirmar_senha'] ?? '';

        if (empty($nome) || empty($email) || empty($senha) || empty($confirmarSenha)) {
            header('Location: ?rota=cadastro&erro=Preencha todos os campos.');
            exit;
        }

        if ($senha !== $confirmarSenha) {
            header('Location: ?rota=cadastro&erro=As senhas não coincidem.');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header('Location: ?rota=cadastro&erro=E-mail inválido.');
            exit;
        }

        $usuarioExistente = $this->usuarioModel->buscarPorEmail($email);

        if ($usuarioExistente) {
            header('Location: ?rota=cadastro&erro=Este usuario já está cadastrado.');
            exit;
        }

        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        $idUsuario = $this->usuarioModel->criarUsuario($nome, $email, $senhaHash);
        header('Location: ?rota=login');
        exit;
    }

    public function logout()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?rota=feed');
            exit;
        }

        $_SESSION = [];
        session_destroy();

        header('Location: ?rota=login');
        exit;
    }

    public function autenticar()
    {
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';

        $usuario = $this->login($email, $senha);

        if ($usuario) {
            $_SESSION['logado'] = true;
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];

            header('Location: ?rota=feed');
            exit;
        }

        header('Location: ?rota=login&erro=1');
        exit;
    }
}
?>