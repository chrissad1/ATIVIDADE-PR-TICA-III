<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Seguidor.php';
require_once __DIR__ . '/../models/Curtida.php';

class PerfilController {
    private $usuarioModel;
    private $postModel;
    private $seguidorModel;
    private $curtidaModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
        $this->postModel = new Post();
        $this->seguidorModel = new Seguidor();
        $this->curtidaModel = new Curtida();
    }

    public function meuPerfil() {
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?rota=login");
            exit;
        }

        $usuario = $this->usuarioModel->buscarPorId($_SESSION['usuario']['id']);
        $erro = "";
        $sucesso = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $acao = $_POST['acao'] ?? '';

            if ($acao == 'editar_perfil') {
                $nome = trim($_POST['nome'] ?? '');
                $username = trim($_POST['username'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $data_nascimento = trim($_POST['data_nascimento'] ?? '');
                $genero = trim($_POST['genero'] ?? '');

                if ($nome == '' || $username == '' || $email == '' || $data_nascimento == '' || $genero == '') {
                    $erro = "Preencha todos os dados do perfil!";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $erro = "Email invalido!";
                } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_nascimento)) {
                    $erro = "Data de nascimento invalida!";
                } elseif (!in_array($genero, array('Feminino', 'Masculino', 'Outro'))) {
                    $erro = "Genero invalido!";
                } elseif ($this->usuarioModel->emailExisteOutro($email, $usuario['id'])) {
                    $erro = "Este email ja esta sendo usado por outro usuario!";
                } elseif ($this->usuarioModel->usernameExisteOutro($username, $usuario['id'])) {
                    $erro = "Este username ja esta sendo usado por outro usuario!";
                } else {
                    if ($this->usuarioModel->atualizarDados($usuario['id'], $nome, $username, $email, $data_nascimento, $genero)) {
                        $sucesso = "Perfil atualizado com sucesso!";
                        $usuario = $this->usuarioModel->buscarPorId($_SESSION['usuario']['id']);
                        $_SESSION['usuario']['nome'] = $usuario['nome'];
                        $_SESSION['usuario']['username'] = $usuario['username'];
                        $_SESSION['usuario']['email'] = $usuario['email'];
                    } else {
                        $erro = "Erro ao salvar perfil!";
                    }
                }
            }

            if ($acao == 'alterar_foto') {
                if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == UPLOAD_ERR_OK) {
                    $extensao = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                    if (!in_array($extensao, array('jpg', 'jpeg', 'png'))) {
                        $erro = "Formato invalido! Use JPG, JPEG ou PNG.";
                    } elseif ($_FILES['avatar']['size'] > 5 * 1024 * 1024) {
                        $erro = "Arquivo muito grande! Maximo 5MB.";
                    } else {
                        $nomeArquivo = 'avatar_' . $usuario['id'] . '_' . time() . '.' . $extensao;
                        $caminho = 'public/uploads/' . $nomeArquivo;

                        if (!is_dir('public/uploads')) {
                            mkdir('public/uploads', 0755, true);
                        }

                        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $caminho)) {
                            $this->usuarioModel->atualizarFoto($usuario['id'], $caminho);
                            $_SESSION['usuario']['foto'] = $caminho;
                            $sucesso = "Foto atualizada com sucesso!";
                            $usuario = $this->usuarioModel->buscarPorId($_SESSION['usuario']['id']);
                        } else {
                            $erro = "Erro ao salvar a foto!";
                        }
                    }
                } else {
                    $erro = "Selecione uma foto!";
                }
            }

            if ($acao == 'alterar_senha') {
                $senha_atual = $_POST['senha_atual'] ?? '';
                $nova_senha = $_POST['nova_senha'] ?? '';
                $confirmar_senha = $_POST['confirmar_senha'] ?? '';

                if (empty($senha_atual) || empty($nova_senha) || empty($confirmar_senha)) {
                    $erro = "Preencha todos os campos de senha!";
                } elseif (!$this->usuarioModel->verificarSenha($usuario['id'], $senha_atual)) {
                    $erro = "Senha atual incorreta!";
                } elseif (strlen($nova_senha) < 6) {
                    $erro = "Nova senha deve ter no minimo 6 caracteres!";
                } elseif (!preg_match('/[A-Z]/', $nova_senha)) {
                    $erro = "Nova senha precisa de pelo menos 1 letra maiuscula!";
                } elseif (!preg_match('/[0-9]/', $nova_senha)) {
                    $erro = "Nova senha precisa de pelo menos 1 numero!";
                } elseif ($nova_senha !== $confirmar_senha) {
                    $erro = "As senhas nao coincidem!";
                } else {
                    $this->usuarioModel->atualizarSenha($usuario['id'], $nova_senha);
                    $sucesso = "Senha alterada com sucesso!";
                }
            }
        }

        $seguidores = $this->seguidorModel->contarSeguidores($usuario['id']);
        $seguindo = $this->seguidorModel->contarSeguindo($usuario['id']);
        $totalPosts = $this->usuarioModel->contarPosts($usuario['id']);

        require_once __DIR__ . '/../views/perfil.php';
    }

    public function verUsuario() {
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?rota=login");
            exit;
        }

        $id = intval($_GET['id'] ?? 0);
        if (!$id) {
            header("Location: index.php?rota=feed");
            exit;
        }

        $usuarioPerfil = $this->usuarioModel->buscarPorId($id);
        if (!$usuarioPerfil) {
            header("Location: index.php?rota=feed&erro=usuario_nao_existe");
            exit;
        }

        if ($id == $_SESSION['usuario']['id']) {
            header("Location: index.php?rota=perfil");
            exit;
        }

        $posts = $this->postModel->listarPorUsuario($id);
        foreach ($posts as &$post) {
            $post['curtidas'] = $this->curtidaModel->contarCurtidas($post['id']);
            $post['ja_curtiu'] = $this->curtidaModel->usuarioCurtiu($_SESSION['usuario']['id'], $post['id']);
        }

        $seguidores = $this->seguidorModel->contarSeguidores($id);
        $seguindo = $this->seguidorModel->contarSeguindo($id);
        $totalPosts = $this->usuarioModel->contarPosts($id);
        $estaSeguindo = $this->seguidorModel->estaSeguindo($_SESSION['usuario']['id'], $id);
        $ehProprio = false;

        require_once __DIR__ . '/../views/usuario.php';
    }
}
?>
