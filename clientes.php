<?php
// clientes.php
require_once "config.php";
include "cabecalho.php";
include_once "funcoes_clientes.php";

$clientes = obterClientes($pdo);
?>

<div style="margin: 20px 0; text-align: right;">
    <a href="cadastro_cliente.php" style="background-color: #28a745; color: white; text-decoration: none; padding: 10px 15px; font-weight: bold; border-radius: 4px;">
        + Adicionar Novo Cliente
    </a>
</div>

<h2>Lista de Clientes</h2>

<?php
exibirTabelaClientes($clientes);
include "rodape.php";
?>
