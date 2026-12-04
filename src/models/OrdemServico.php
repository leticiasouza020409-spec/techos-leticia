<?php
class OrdemServico {
    private $id;
    private $clienteId;
    private $equipamentoId;
    private $descricaoDefeito;
    private $status;
    private $dataAbertura;

    private $statusPermitidos = ['ABERTA', 'EM_ANDAMENTO', 'CONCLUIDA', 'CANCELADA'];

    public function __construct($id, $clienteId, $equipamentoId, $descricaoDefeito) {
        $this->id = $id;
        $this->clienteId = $clienteId;
        $this->equipamentoId = $equipamentoId;
        $this->descricaoDefeito = $descricaoDefeito;
        $this->status = 'ABERTA'; // Status inicial padrão
        $this->dataAbertura = date('Y-m-d H:i:s');
    }

    public function getStatus() {
        return $this->status;
    }

    public function setStatus($novoStatus) {
        if (!in_array($novoStatus, $this->statusPermitidos)) {
            throw new Exception("Erro: Status de OS inválido.");
        }
        $this->status = $novoStatus;
    }
}
?>
