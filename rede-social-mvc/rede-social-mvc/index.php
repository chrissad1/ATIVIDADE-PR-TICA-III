<?php
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/routes/web.php';

$rota = isset($_GET['rota']) ? $_GET['rota'] : '';

if (!isset($rotas[$rota])) {
    $rota = '';
}

$destino = $rotas[$rota];
$partes = explode('@', $destino);
$controllerNome = $partes[0];
$metodo = $partes[1];

$arquivoController = __DIR__ . '/app/controllers/' . $controllerNome . '.php';
if (file_exists($arquivoController)) {
    require_once $arquivoController;
    $controller = new $controllerNome();
    $controller->$metodo();
} else {
    echo "Pagina nao encontrada!";
}
?>
