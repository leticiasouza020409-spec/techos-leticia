<?php
require_once __DIR__ . '/Database.php';

class OrdemServicoModel {
    
    public static function listarTodas() {
        $pdo = Database::conectar();
        $stmt = $pdo->prepare("SELECT * FROM ordens_servico ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function buscarPorId($id) {
        $pdo = Database::conectar();
        $stmt = $pdo->prepare("SELECT * FROM ordens_servico WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function criar($cliente_id, $equipamento_id, $descricao_defeito, $tecnico_id = null) {
        $pdo = Database::conectar();
        $stmt = $pdo->prepare("
            INSERT INTO ordens_servico (cliente_id, equipamento_id, tecnico_id, descricao_defeito, status) 
            VALUES (:cliente_id, :equipamento_id, :tecnico_id, :descricao_defeito, 'ABERTA')
        ");
        
        return $stmt->execute([
            'cliente_id' => $cliente_id,
            'equipamento_id' => $equipamento_id,
            'tecnico_id' => $tecnico_id,
            'descricao_defeito' => $descricao_defeito
        ]);
    }

    /**
     * Finaliza uma Ordem de Serviço utilizando transação ACID (beginTransaction, commit, rollback)
     */
    public static function concluirOsComTransacao($id, $valor_servico) {
        $pdo = Database::conectar();
        
        try {
            // Inicia a transação ACID
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                UPDATE ordens_servico 
                SET status = 'CONCLUIDA', valor_servico = :valor_servico 
                WHERE id = :id
            ");
            
            $stmt->execute([
                'valor_servico' => $valor_servico,
                'id' => $id
            ]);

            // Confirma a transação se tudo ocorrer bem
            $pdo->commit();
            return true;

        } catch (Exception $e) {
            // Reverte a transação em caso de qualquer falha
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw new Exception("Erro ao concluir OS (transação revertida): " . $e->getMessage());
        }
    }
}
?>
