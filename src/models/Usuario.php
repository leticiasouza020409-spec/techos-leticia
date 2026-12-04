<?php
abstract class Usuario {
    protected $id;
    protected $nome;
    protected $email;
    protected $senhaHash;
    protected $perfil;

    public function __construct($id, $nome, $email, $senhaHash, $perfil) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Erro: E-mail inválido.");
        }
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->senhaHash = password_hash($senhaHash, PASSWORD_DEFAULT);
        $this->perfil = $perfil;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getEmail() {
        return $this->email;
    }

    // Método abstrato que obriga as subclasses a implementarem suas próprias permissões (Polimorfismo)
    abstract public function obterPermissoes();
}
?>
