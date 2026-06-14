<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Seguidor.php';

class BuscaController {
    private $usuarioModel;
    private $seguidorModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
        $this->seguidorModel = new Seguidor();
    }

    public function buscar() {
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?rota=login");
            exit;
        }

        $termo = '';
        $resultados = array();
        $erroBusca = '';

        if (isset($_GET['q'])) {
            $termo = trim(strip_tags($_GET['q']));
            if ($termo == '') {
                $erroBusca = 'Digite um nome ou username para buscar.';
            } else {
                $resultados = $this->usuarioModel->buscarUsuarios($termo);
                foreach ($resultados as &$u) {
                    $u['seguindo'] = $this->seguidorModel->estaSeguindo($_SESSION['usuario']['id'], $u['id']);
                }
            }
        }

        require_once __DIR__ . '/../views/buscar_usuarios.php';
    }

    public function seguir() {
        if (!isset($_SESSION['usuario'])) {
            echo json_encode(array('erro' => 'Nao autenticado'));
            exit;
        }

        header('Content-Type: application/json');
        $dados = json_decode(file_get_contents('php://input'), true);
        $seguindo_id = intval($dados['usuario_id'] ?? 0);

        if (!$seguindo_id) {
            echo json_encode(array('erro' => 'ID invalido'));
            exit;
        }

        $usuario = $this->usuarioModel->buscarPorId($seguindo_id);
        if (!$usuario) {
            echo json_encode(array('erro' => 'Usuario nao encontrado'));
            exit;
        }

        if ($seguindo_id == $_SESSION['usuario']['id']) {
            echo json_encode(array('erro' => 'Nao pode seguir voce mesmo'));
            exit;
        }

        $resultado = $this->seguidorModel->toggle($_SESSION['usuario']['id'], $seguindo_id);
        $seguidores = $this->seguidorModel->contarSeguidores($seguindo_id);
        echo json_encode(array('sucesso' => true, 'seguindo' => $resultado['seguindo'], 'seguidores' => $seguidores));
        exit;
    }
}
?>
