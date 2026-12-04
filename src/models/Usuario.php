<?php
class Usuario {
    private $id;
    private $nome;
    private $email;
    private $senhaHash;
    private $perfil;

    public function __construct($id, $nome, $email, $senhaHash, $perfil, $jaEhHash = true) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Erro: E-mail inválido.");
        }
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->senhaHash = $jaEhHash ? $senhaHash : password_hash($senhaHash, PASSWORD_DEFAULT);
        $this->perfil = $perfil;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getNome() {
        return $this->nome;
    }

    public function verificarSenha($senhaPlana) {
        return password_verify($senhaPlana, $this->senhaHash);
    }
}
?>
