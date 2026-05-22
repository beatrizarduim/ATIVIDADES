<?php
// index.php — página principal

require_once "config.php";    
include      "cabecalho.php"; 
include_once "funcoes.php";   

// Buscando os contatos
$contatos = obterContatos($pdo);
?>

<div style="margin: 20px 0; text-align: right;">
    <a href="cadastro_contato.php" style="background-color: #28a745; color: white; text-decoration: none; padding: 10px 15px; font-weight: bold; border-radius: 4px;">
        + Adicionar Novo Contato
    </a>
</div>

<?php
// Exibe a tabela HTML com a listagem
exibirTabelaContatos($contatos);

include "rodape.php";
?>