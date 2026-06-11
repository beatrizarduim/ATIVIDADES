<?php

class Contato {
    private $id;
    private $nome;
    private $email;
    private $telefone;

    public function __construct($nome, $email, $telefone, $id = null) {
        $this->id       = $id;
        $this->nome     = trim($nome);
        $this->email    = trim($email);
        $this->telefone = trim($telefone);
    }

    public function getId()       { return $this->id; }
    public function getNome()     { return $this->nome; }
    public function getEmail()    { return $this->email; }
    public function getTelefone() { return $this->telefone; }
}