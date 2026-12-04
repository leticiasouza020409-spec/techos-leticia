<?php
require_once __DIR__ . '/../models/OrdemServico.php';

class OrdemServicoController {
    public function listar() {
        // Simulação de listagem de ordens de serviço para a View
        $ordens = [
            ["id" => 1, "equipamento" => "Notebook Dell", "status" => "ABERTA"],
            ["id" => 2, "equipamento" => "Impressora HP", "status" => "EM_ANDAMENTO"]
        ];
        
        return $ordens;
    }
}
?>
