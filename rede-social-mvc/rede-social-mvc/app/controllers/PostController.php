<?php
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Curtida.php';

class PostController {
    private $postModel;
    private $curtidaModel;

    public function __construct() {
        $this->postModel = new Post();
        $this->curtidaModel = new Curtida();
    }

    public function feed() {
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?rota=login");
            exit;
        }

        $usuario = $_SESSION['usuario'];
        $posts = $this->postModel->listarFeedSeguindo($usuario['id']);

        // se nao segue ngm, mostra todos
        if (empty($posts)) {
            $posts = $this->postModel->listarTodos();
        }

        require_once __DIR__ . '/../views/feed/feed.php';
    }

    public function criar() {
        if (!isset($_SESSION['usuario'])) {
            echo json_encode(array('erro' => 'Nao autenticado'));
            exit;
        }

        header('Content-Type: application/json');
        $dados = json_decode(file_get_contents('php://input'), true);

        if (empty($dados['conteudo'])) {
            echo json_encode(array('erro' => 'Conteudo vazio'));
            exit;
        }

        $postId = $this->postModel->criar($_SESSION['usuario']['id'], $dados['conteudo']);
        if ($postId) {
            echo json_encode(array('sucesso' => true, 'id' => $postId));
        } else {
            echo json_encode(array('erro' => 'Erro ao criar post'));
        }
        exit;
    }

    public function curtir() {
        if (!isset($_SESSION['usuario'])) {
            echo json_encode(array('erro' => 'Nao autenticado'));
            exit;
        }

        header('Content-Type: application/json');
        $dados = json_decode(file_get_contents('php://input'), true);
        $postId = intval($dados['postId'] ?? 0);

        if (!$postId) {
            echo json_encode(array('erro' => 'ID do post nao informado'));
            exit;
        }

        $resultado = $this->curtidaModel->toggle($_SESSION['usuario']['id'], $postId);
        echo json_encode(array('sucesso' => true, 'curtiu' => $resultado['curtiu'], 'curtidas' => $resultado['curtidas']));
        exit;
    }

    public function listarPosts() {
        header('Content-Type: application/json');
        if (!isset($_SESSION['usuario'])) {
            echo json_encode(array('erro' => 'Nao autenticado'));
            exit;
        }

        $posts = $this->postModel->listarFeedSeguindo($_SESSION['usuario']['id']);
        if (empty($posts)) {
            $posts = $this->postModel->listarTodos();
        }

        // adicionar info de curtidas
        foreach ($posts as &$post) {
            $post['curtidas'] = $this->curtidaModel->contarCurtidas($post['id']);
            $post['ja_curtiu'] = $this->curtidaModel->usuarioCurtiu($_SESSION['usuario']['id'], $post['id']);
            $post['comentarios'] = $this->postModel->listarComentarios($post['id']);
        }

        echo json_encode($posts);
        exit;
    }

    public function comentar() {
        header('Content-Type: application/json');
        if (!isset($_SESSION['usuario'])) {
            echo json_encode(array('erro' => 'Nao autenticado'));
            exit;
        }

        $dados = json_decode(file_get_contents('php://input'), true);
        $postId = intval($dados['postId'] ?? 0);
        $texto = trim($dados['texto'] ?? '');

        if (!$postId) {
            echo json_encode(array('erro' => 'Post invalido'));
            exit;
        }

        if ($texto == '') {
            echo json_encode(array('erro' => 'Comentario nao pode ficar vazio'));
            exit;
        }

        $id = $this->postModel->criarComentario($_SESSION['usuario']['id'], $postId, $texto);
        if ($id) {
            echo json_encode(array('sucesso' => true));
        } else {
            echo json_encode(array('erro' => 'Erro ao comentar'));
        }
        exit;
    }
}
?>
