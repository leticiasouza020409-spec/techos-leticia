<?php
// Configuração de CORS para suportar múltiplos clientes (Web e Mobile)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Responde imediatamente a requisições de pré-voo (OPTIONS) do CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../controllers/api/OsApiController.php';

$controller = new OsApiController();
$method = $_SERVER['REQUEST_METHOD'];
$pathInfo = $_SERVER['PATH_INFO'] ?? '';

// Função auxiliar para padronizar o envelope JSON de resposta
function responderJson($sucesso, $dados = null, $mensagem = "", $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode([
        "sucesso" => $sucesso,
        "dados" => $dados,
        "mensagem" => $mensagem
    ]);
    exit;
}

if (strpos($pathInfo, '/os') !== false) {
    $parts = explode('/', trim($pathInfo, '/'));
    $id = isset($parts[1]) ? intval($parts[1]) : null;

    switch ($method) {
        case 'GET':
            $osMock = [
                ["id" => 1, "cliente" => "João Silva", "equipamento" => "Notebook Dell", "status" => "ABERTA"],
                ["id" => 2, "cliente" => "Maria Souza", "equipamento" => "Impressora HP", "status" => "EM_ANDAMENTO"]
            ];
            responderJson(true, $osMock, "Ordens de serviço listadas com sucesso.", 200);
            break;
            
        case 'POST':
            $data = json_decode(file_get_contents("php://input"), true);
            if (!isset($data['cliente']) || !isset($data['equipamento'])) {
                responderJson(false, null, "Dados incompletos para cadastro da OS.", 400);
            }
            responderJson(true, $data, "Ordem de serviço criada com sucesso.", 201);
            break;

        case 'PUT':
            if ($id <= 0) {
                responderJson(false, null, "Ordem de serviço não encontrada.", 404);
            }
            responderJson(true, ["id" => $id], "Ordem de serviço atualizada com sucesso.", 200);
            break;

        case 'DELETE':
            if ($id <= 0) {
                responderJson(false, null, "Ordem de serviço não encontrada.", 404);
            }
            responderJson(true, null, "Ordem de serviço removida com sucesso.", 200);
            break;

        default:
            responderJson(false, null, "Método HTTP não suportado.", 405);
            break;
    }
} else {
    responderJson(false, null, "Endpoint não encontrado.", 404);
}
?>
