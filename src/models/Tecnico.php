<?php
require_once 'Usuario.php';

class Tecnico extends Usuario {
    private $especialidade;

    public function __construct($id, $nome, $email, $senhaHash, $especialidade) {
        parent::__construct($id, $nome, $email, $senhaHash, 'TECNICO');
        $this->especialidade = $especialidade;
    }

    public function getEspecialidade() {
        return $this->especialidade;
    }

    // Sobrescrita do método polimórfico
    public function obterPermissoes() {
        return ['VISUALIZAR_OS', 'ATUALIZAR_STATUS_OS', 'FINALIZAR_OS'];
    }
}
?>
