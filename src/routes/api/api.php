<?php
require_once __DIR__ . '/../../controllers/api/OsApiController.php';

$controller = new OsApiController();
$method = $_SERVER['REQUEST_METHOD'];
$pathInfo = $_SERVER['PATH_INFO'] ?? '';

// Roteamento básico baseado no verbo HTTP e parâmetros da URL
if (strpos($pathInfo, '/os') !== false) {
    $parts = explode('/', trim($pathInfo, '/'));
    $id = isset($parts[1]) ? intval($parts[1]) : null;

    switch ($method) {
        case 'GET':
            $controller->listar();
            break;
        case 'POST':
            $controller->criar();
            break;
        case 'PUT':
            $controller->atualizar($id);
            break;
        case 'DELETE':
            $controller->remover($id);
            break;
        default:
            http_response_code(405); // Method Not Allowed
            echo json_encode(["erro" => "Método HTTP não suportado."]);
            break;
    }
} else {
    http_response_code(404);
    echo json_encode(["erro" => "Endpoint não encontrado."]);
}
?>
