<?php
require_once __DIR__ . '/../../config/database.php';

class Post {
    private $conexao;

    public function __construct() {
        global $conexao;
        $this->conexao = $conexao;
    }

    public function criar($usuario_id, $conteudo) {
        $usuario_id = intval($usuario_id);
        $conteudo = $this->conexao->real_escape_string(trim($conteudo));
        $sql = "INSERT INTO posts (usuario_id, conteudo) VALUES ($usuario_id, '$conteudo')";
        if ($this->conexao->query($sql)) {
            return $this->conexao->insert_id;
        }
        return false;
    }

    public function listarTodos() {
        $sql = "SELECT p.*, u.nome, u.username, u.foto FROM posts p 
                INNER JOIN usuarios u ON p.usuario_id = u.id 
                ORDER BY p.created_at DESC";
        $resultado = $this->conexao->query($sql);
        $posts = array();
        if ($resultado) {
            while ($row = $resultado->fetch_assoc()) {
                $posts[] = $row;
            }
        }
        return $posts;
    }

    public function listarPorUsuario($usuario_id) {
        $usuario_id = intval($usuario_id);
        $sql = "SELECT p.*, u.nome, u.username, u.foto FROM posts p 
                INNER JOIN usuarios u ON p.usuario_id = u.id 
                WHERE p.usuario_id = $usuario_id 
                ORDER BY p.created_at DESC";
        $resultado = $this->conexao->query($sql);
        $posts = array();
        if ($resultado) {
            while ($row = $resultado->fetch_assoc()) {
                $posts[] = $row;
            }
        }
        return $posts;
    }

    public function listarFeedSeguindo($usuario_id) {
        $usuario_id = intval($usuario_id);
        $sql = "SELECT p.*, u.nome, u.username, u.foto FROM posts p 
                INNER JOIN usuarios u ON p.usuario_id = u.id 
                WHERE p.usuario_id = $usuario_id 
                OR p.usuario_id IN (SELECT seguindo_id FROM seguidores WHERE seguidor_id = $usuario_id)
                ORDER BY p.created_at DESC";
        $resultado = $this->conexao->query($sql);
        $posts = array();
        if ($resultado) {
            while ($row = $resultado->fetch_assoc()) {
                $posts[] = $row;
            }
        }
        return $posts;
    }

    public function buscarPorId($id) {
        $id = intval($id);
        $sql = "SELECT p.*, u.nome, u.username, u.foto FROM posts p 
                INNER JOIN usuarios u ON p.usuario_id = u.id 
                WHERE p.id = $id";
        $resultado = $this->conexao->query($sql);
        if ($resultado && $resultado->num_rows > 0) {
            return $resultado->fetch_assoc();
        }
        return null;
    }

    public function excluir($id, $usuario_id) {
        $id = intval($id);
        $usuario_id = intval($usuario_id);
        $sql = "DELETE FROM posts WHERE id = $id AND usuario_id = $usuario_id";
        return $this->conexao->query($sql);
    }

    public function criarComentario($usuario_id, $post_id, $texto) {
        $usuario_id = intval($usuario_id);
        $post_id = intval($post_id);
        $texto = $this->conexao->real_escape_string(trim($texto));

        if ($texto == '') return false;

        $sql = "INSERT INTO comentarios (usuario_id, post_id, texto) VALUES ($usuario_id, $post_id, '$texto')";
        if ($this->conexao->query($sql)) {
            return $this->conexao->insert_id;
        }
        return false;
    }

    public function listarComentarios($post_id) {
        $post_id = intval($post_id);
        $sql = "SELECT c.*, u.nome, u.username FROM comentarios c
                INNER JOIN usuarios u ON c.usuario_id = u.id
                WHERE c.post_id = $post_id
                ORDER BY c.created_at ASC";
        $resultado = $this->conexao->query($sql);
        $comentarios = array();
        if ($resultado) {
            while ($row = $resultado->fetch_assoc()) {
                $comentarios[] = $row;
            }
        }
        return $comentarios;
    }
}
?>
