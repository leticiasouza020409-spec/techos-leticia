<?php
require_once 'Usuario.php';

class Atendente extends Usuario {
    private $turno;

    public function __construct($id, $nome, $email, $senhaHash, $turno) {
        parent::__construct($id, $nome, $email, $senhaHash, 'ATENDENTE');
        $this->turno = $turno;
    }

    public function getTurno() {
        return $this->turno;
    }

    // Sobrescrita do método polimórfico
    public function obterPermissoes() {
        return ['CADASTRAR_CLIENTE', 'CADASTRAR_EQUIPAMENTO', 'ABRIR_OS', 'VISUALIZAR_OS'];
    }
}
?>
