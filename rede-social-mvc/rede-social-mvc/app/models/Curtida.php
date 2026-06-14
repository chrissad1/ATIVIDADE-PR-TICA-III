<?php
require_once __DIR__ . '/../../config/database.php';

class Curtida {
    private $conexao;

    public function __construct() {
        global $conexao;
        $this->conexao = $conexao;
    }

    public function curtir($usuario_id, $post_id) {
        $usuario_id = intval($usuario_id);
        $post_id = intval($post_id);
        $sql = "INSERT INTO curtidas (usuario_id, post_id) VALUES ($usuario_id, $post_id)";
        return $this->conexao->query($sql);
    }

    public function descurtir($usuario_id, $post_id) {
        $usuario_id = intval($usuario_id);
        $post_id = intval($post_id);
        $sql = "DELETE FROM curtidas WHERE usuario_id = $usuario_id AND post_id = $post_id";
        return $this->conexao->query($sql);
    }

    public function usuarioCurtiu($usuario_id, $post_id) {
        $usuario_id = intval($usuario_id);
        $post_id = intval($post_id);
        $sql = "SELECT id FROM curtidas WHERE usuario_id = $usuario_id AND post_id = $post_id";
        $resultado = $this->conexao->query($sql);
        return $resultado && $resultado->num_rows > 0;
    }

    public function contarCurtidas($post_id) {
        $post_id = intval($post_id);
        $sql = "SELECT COUNT(*) as total FROM curtidas WHERE post_id = $post_id";
        $resultado = $this->conexao->query($sql);
        if ($resultado) {
            $row = $resultado->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }

    public function toggle($usuario_id, $post_id) {
        if ($this->usuarioCurtiu($usuario_id, $post_id)) {
            $this->descurtir($usuario_id, $post_id);
            return array('curtiu' => false, 'curtidas' => $this->contarCurtidas($post_id));
        } else {
            $this->curtir($usuario_id, $post_id);
            return array('curtiu' => true, 'curtidas' => $this->contarCurtidas($post_id));
        }
    }
}
?>
