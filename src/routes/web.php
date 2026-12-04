<?php
// Roteador simples simulando o mapeamento de requisições
$rota = $_GET['route'] ?? 'home';

switch ($rota) {
    case 'os':
        require_once __DIR__ . '/../controllers/OrdemServicoController.php';
        $controller = new OrdemServicoController();
        $dados = $controller->listar();
        echo json_encode($dados);
        break;
    case 'home':
    default:
        require_once __DIR__ . '/../views/index.php';
        break;
}
?>
