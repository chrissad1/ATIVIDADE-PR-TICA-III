<?php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    public function login() {
        $erro = "";
        $email = isset($_GET['email']) ? trim($_GET['email']) : "";
        $sucesso = "";
        
        if (isset($_GET['cadastrado']) && $email) {
            $sucesso = "Conta criada com sucesso! Digite sua senha para entrar.";
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email']);
            $senha = $_POST['senha'];

            if (empty($email) || empty($senha)) {
                $erro = "Preencha todos os campos!";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erro = "Email invalido!";
            } else {
                $usuario = $this->usuarioModel->buscarPorEmail($email);
                if ($usuario && password_verify($senha, $usuario['senha'])) {
                    $_SESSION['usuario'] = array(
                        'id' => $usuario['id'],
                        'nome' => $usuario['nome'],
                        'username' => '@' . $usuario['username'],
                        'email' => $usuario['email'],
                        'foto' => $usuario['foto'],
                        'isAdmin' => $usuario['isAdmin'] ?? false
                    );
                    header("Location: index.php?rota=feed");
                    exit;
                } else {
                    $erro = "Email ou senha invalidos!";
                }
            }
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function cadastro() {
        $erro = "";
        $dados = array(
            'nome' => '',
            'username' => '',
            'email' => '',
            'data_nascimento' => '',
            'genero' => ''
        );

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $dados['nome'] = trim($_POST['nome']);
            $dados['username'] = trim($_POST['username']);
            $dados['email'] = trim($_POST['email']);
            $senha = trim($_POST['senha']);
            $confirmar = trim($_POST['confirmar']);
            $dados['data_nascimento'] = $_POST['data_nascimento'];
            $dados['genero'] = $_POST['genero'];

            if (empty($dados['nome']) || empty($dados['username']) || empty($dados['email']) || empty($senha) || empty($dados['data_nascimento']) || empty($dados['genero'])) {
                $erro = "Preencha todos os campos!";
            } elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
                $erro = "Email invalido!";
            } elseif (strlen($senha) < 6) {
                $erro = "Senha precisa ter no minimo 6 caracteres!";
            } elseif (!preg_match('/[A-Z]/', $senha)) {
                $erro = "Senha precisa conter pelo menos 1 letra maiuscula!";
            } elseif (!preg_match('/[0-9]/', $senha)) {
                $erro = "Senha precisa conter pelo menos 1 numero!";
            } elseif ($senha !== $confirmar) {
                $erro = "As senhas nao coincidem!";
            } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dados['data_nascimento'])) {
                $erro = "Data de nascimento invalida!";
            } elseif (!in_array($dados['genero'], array('Feminino', 'Masculino', 'Outro'))) {
                $erro = "Genero invalido!";
            } elseif ($this->usuarioModel->emailExiste($dados['email'])) {
                $erro = "Este email ja esta cadastrado!";
            } elseif ($this->usuarioModel->usernameExiste($dados['username'])) {
                $erro = "Este nome de usuario ja esta em uso!";
            } else {
                $data = new DateTime($dados['data_nascimento']);
                $hoje = new DateTime();
                $idade = $hoje->diff($data)->y;

                if ($idade < 13) {
                    $erro = "Voce deve ter pelo menos 13 anos para se cadastrar!";
                } else {
                    $novoId = $this->usuarioModel->criar(
                        $dados['nome'],
                        $dados['username'],
                        $dados['email'],
                        $senha,
                        $dados['data_nascimento'],
                        $dados['genero']
                    );
                    if ($novoId) {
                        header("Location: index.php?rota=login&email=" . urlencode($dados['email']) . "&cadastrado=1");
                        exit;
                    } else {
                        $erro = "Erro ao criar conta!";
                    }
                }
            }
        }

        require_once __DIR__ . '/../views/auth/cadastro.php';
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: index.php?rota=login");
        exit;
    }
}
?>
