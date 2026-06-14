<?php
require_once __DIR__ . '/../../config/database.php';

class Seguidor {
    private $conexao;

    public function __construct() {
        global $conexao;
        $this->conexao = $conexao;
    }

    public function seguir($seguidor_id, $seguindo_id) {
        $seguidor_id = intval($seguidor_id);
        $seguindo_id = intval($seguindo_id);
        if ($seguidor_id == $seguindo_id) return false;
        $sql = "INSERT INTO seguidores (seguidor_id, seguindo_id) VALUES ($seguidor_id, $seguindo_id)";
        return $this->conexao->query($sql);
    }

    public function deixarDeSeguir($seguidor_id, $seguindo_id) {
        $seguidor_id = intval($seguidor_id);
        $seguindo_id = intval($seguindo_id);
        $sql = "DELETE FROM seguidores WHERE seguidor_id = $seguidor_id AND seguindo_id = $seguindo_id";
        return $this->conexao->query($sql);
    }

    public function estaSeguindo($seguidor_id, $seguindo_id) {
        $seguidor_id = intval($seguidor_id);
        $seguindo_id = intval($seguindo_id);
        $sql = "SELECT id FROM seguidores WHERE seguidor_id = $seguidor_id AND seguindo_id = $seguindo_id";
        $resultado = $this->conexao->query($sql);
        return $resultado && $resultado->num_rows > 0;
    }

    public function contarSeguidores($usuario_id) {
        $usuario_id = intval($usuario_id);
        $sql = "SELECT COUNT(*) as total FROM seguidores WHERE seguindo_id = $usuario_id";
        $resultado = $this->conexao->query($sql);
        if ($resultado) {
            $row = $resultado->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }

    public function contarSeguindo($usuario_id) {
        $usuario_id = intval($usuario_id);
        $sql = "SELECT COUNT(*) as total FROM seguidores WHERE seguidor_id = $usuario_id";
        $resultado = $this->conexao->query($sql);
        if ($resultado) {
            $row = $resultado->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }

    public function toggle($seguidor_id, $seguindo_id) {
        if ($seguidor_id == $seguindo_id) return array('seguindo' => false);
        if ($this->estaSeguindo($seguidor_id, $seguindo_id)) {
            $this->deixarDeSeguir($seguidor_id, $seguindo_id);
            return array('seguindo' => false);
        } else {
            $this->seguir($seguidor_id, $seguindo_id);
            return array('seguindo' => true);
        }
    }
}
?>
