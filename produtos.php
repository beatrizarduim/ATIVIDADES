<?php
// produtos.php — Listagem de Produtos
require_once "config.php";
include "cabecalho.php";
include_once "funcoes_produtos.php";

$produtos = obterProdutos($pdo);
?>

<div style="margin: 20px 0; text-align: right;">
    <a href="cadastro_produto.php" style="background-color: #28a745; color: white; text-decoration: none; padding: 10px 15px; font-weight: bold; border-radius: 4px;">
        + Adicionar Novo Produto
    </a>
</div>

<h2>Módulo de Produtos</h2>

<?php
exibirTabelaProdutos($produtos);

include "rodape.php";
?>

