<?php
require_once __DIR__ . '/../../config/database.php';

class Usuario {
    private $conexao;

    public function __construct() {
        global $conexao;
        $this->conexao = $conexao;
    }

    public function buscarPorEmail($email) {
        $email = $this->conexao->real_escape_string(trim($email));
        $sql = "SELECT * FROM usuarios WHERE email = '$email'";
        $resultado = $this->conexao->query($sql);
        if ($resultado && $resultado->num_rows > 0) {
            return $resultado->fetch_assoc();
        }
        return null;
    }

    public function buscarPorId($id) {
        $id = intval($id);
        $sql = "SELECT * FROM usuarios WHERE id = $id";
        $resultado = $this->conexao->query($sql);
        if ($resultado && $resultado->num_rows > 0) {
            return $resultado->fetch_assoc();
        }
        return null;
    }

    public function criar($nome, $username, $email, $senha, $data_nascimento, $genero) {
        $nome = $this->conexao->real_escape_string(trim($nome));
        $username = $this->conexao->real_escape_string(trim($username));
        $email = $this->conexao->real_escape_string(trim($email));
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        $data_nascimento = $this->conexao->real_escape_string($data_nascimento);
        $genero = $this->conexao->real_escape_string($genero);

        $sql = "INSERT INTO usuarios (nome, username, email, senha, data_nascimento, genero) 
                VALUES ('$nome', '$username', '$email', '$senha_hash', '$data_nascimento', '$genero')";
        
        if ($this->conexao->query($sql)) {
            return $this->conexao->insert_id;
        }
        return false;
    }

    public function emailExiste($email) {
        $email = $this->conexao->real_escape_string(trim($email));
        $sql = "SELECT id FROM usuarios WHERE email = '$email'";
        $resultado = $this->conexao->query($sql);
        return $resultado && $resultado->num_rows > 0;
    }

    public function usernameExiste($username) {
        $username = $this->conexao->real_escape_string(trim($username));
        $sql = "SELECT id FROM usuarios WHERE username = '$username'";
        $resultado = $this->conexao->query($sql);
        return $resultado && $resultado->num_rows > 0;
    }

    public function atualizarFoto($id, $foto) {
        $id = intval($id);
        $foto = $this->conexao->real_escape_string($foto);
        $sql = "UPDATE usuarios SET foto = '$foto' WHERE id = $id";
        return $this->conexao->query($sql);
    }

    public function atualizarSenha($id, $nova_senha) {
        $id = intval($id);
        $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET senha = '$senha_hash' WHERE id = $id";
        return $this->conexao->query($sql);
    }

    public function verificarSenha($id, $senha) {
        $usuario = $this->buscarPorId($id);
        if ($usuario) {
            return password_verify($senha, $usuario['senha']);
        }
        return false;
    }

    public function buscarUsuarios($termo) {
        $termo = $this->conexao->real_escape_string(trim($termo));
        $sql = "SELECT id, nome, username, foto FROM usuarios WHERE nome LIKE '%$termo%' OR username LIKE '%$termo%' ORDER BY nome ASC";
        $resultado = $this->conexao->query($sql);
        $usuarios = array();
        if ($resultado) {
            while ($row = $resultado->fetch_assoc()) {
                $usuarios[] = $row;
            }
        }
        return $usuarios;
    }

    public function emailExisteOutro($email, $id) {
        $email = $this->conexao->real_escape_string(trim($email));
        $id = intval($id);
        $sql = "SELECT id FROM usuarios WHERE email = '$email' AND id != $id";
        $resultado = $this->conexao->query($sql);
        return $resultado && $resultado->num_rows > 0;
    }

    public function usernameExisteOutro($username, $id) {
        $username = $this->conexao->real_escape_string(trim($username));
        $id = intval($id);
        $sql = "SELECT id FROM usuarios WHERE username = '$username' AND id != $id";
        $resultado = $this->conexao->query($sql);
        return $resultado && $resultado->num_rows > 0;
    }

    public function atualizarDados($id, $nome, $username, $email, $data_nascimento, $genero) {
        $id = intval($id);
        $nome = $this->conexao->real_escape_string(trim($nome));
        $username = $this->conexao->real_escape_string(trim($username));
        $email = $this->conexao->real_escape_string(trim($email));
        $data_nascimento = $this->conexao->real_escape_string($data_nascimento);
        $genero = $this->conexao->real_escape_string($genero);

        $sql = "UPDATE usuarios SET nome = '$nome', username = '$username', email = '$email', data_nascimento = '$data_nascimento', genero = '$genero' WHERE id = $id";
        return $this->conexao->query($sql);
    }

    public function contarPosts($id) {
        $id = intval($id);
        $sql = "SELECT COUNT(*) as total FROM posts WHERE usuario_id = $id";
        $resultado = $this->conexao->query($sql);
        if ($resultado) {
            $row = $resultado->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }
}
?>
