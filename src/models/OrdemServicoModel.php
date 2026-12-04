<?php
require_once __DIR__ . '/Database.php';

class OrdemServicoModel {
    
    /**
     * Lista todas as ordens de serviço do banco de dados
     */
    public static function listarTodas() {
        $pdo = Database::conectar();
        $stmt = $pdo->prepare("SELECT * FROM ordens_servico ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Busca uma ordem de serviço por ID de forma segura (parametrizada)
     */
    public static function buscarPorId($id) {
        $pdo = Database::conectar();
        $stmt = $pdo->prepare("SELECT * FROM ordens_servico WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Cadastra uma nova ordem de serviço utilizando prepared statements
     */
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
     * Atualiza o status de uma ordem de serviço de forma parametrizada
     */
    public static function atualizarStatus($id, $status) {
        $pdo = Database::conectar();
        $stmt = $pdo->prepare("UPDATE ordens_servico SET status = :status WHERE id = :id");
        return $stmt->execute([
            'status' => $status,
            'id' => $id
        ]);
    }
}
?>
