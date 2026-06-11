<?php
class Produto {
    private $id;
    private $nome;
    private $descricao;
    private $preco;
    private $estoque;
    private $imagem;

    public function __construct($nome, $descricao, $preco, $estoque, $imagem = null, $id = null) {
        $this->id        = $id;
        $this->nome      = trim($nome);
        $this->descricao = trim($descricao);
        $this->preco     = floatval($preco);
        $this->estoque   = intval($estoque);
        $this->imagem    = $imagem;
    }

    public function getId()        { return $this->id; }
    public function getNome()      { return $this->nome; }
    public function getDescricao() { return $this->descricao; }
    public function getPreco()     { return $this->preco; }
    public function getEstoque()   { return $this->estoque; }
    public function getImagem()    { return $this->imagem; }
}