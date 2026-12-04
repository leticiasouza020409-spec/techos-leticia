<?php
require_once __DIR__ . '/../models/OrdemServico.php';

class OrdemServicoFactory {
    public static function criarOrdemServico($id, $clienteId, $equipamentoId, $descricaoDefeito, $tipoPrioridade = 'NORMAL') {
        $os = new OrdemServico($id, $clienteId, $equipamentoId, $descricaoDefeito);
        
        // Regra adicional aplicada pela Factory baseada na prioridade
        if ($tipoPrioridade === 'URGENTE') {
            // Poderia ajustar prazos ou tags adicionais aqui
        }

        return $os;
    }
}
?>
