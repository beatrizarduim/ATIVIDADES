<?php
// models/Cliente.php

class Cliente {
    private $id;
    private $nome;
    private $cpf;
    private $email;
    private $telefone;
    private $endereco;

    public function __construct($nome, $cpf, $email, $telefone, $endereco, $id = null) {
        $this->id       = $id;
        $this->nome     = trim($nome);
        $this->cpf      = trim($cpf);
        $this->email    = trim($email);
        $this->telefone = trim($telefone);
        $this->endereco = trim($endereco);
    }

    public function getId()       { return $this->id; }
    public function getNome()     { return $this->nome; }
    public function getCpf()      { return $this->cpf; }
    public function getEmail()    { return $this->email; }
    public function getTelefone() { return $this->telefone; }
    public function getEndereco() { return $this->endereco; }
}