<?php
// funcoes_clientes.php

function obterClientes($pdo) {
    $stmt = $pdo->query("SELECT * FROM clientes");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function exibirTabelaClientes($clientes) {
    echo "<table style='width: 100%; border-collapse: collapse; margin-top: 15px;'>";
    echo "<tr style='background-color: #e9ecef; text-align: left;'>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>#</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>Nome</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>CPF</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>E-mail</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>Telefone</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>Endereço</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>Ações</th>
          </tr>";

    if (empty($clientes)) {
        echo "<tr><td colspan='7' style='text-align: center; padding: 15px;'>Nenhum cliente encontrado.</td></tr>";
    } else {
        foreach ($clientes as $c) {
            echo "<tr style='border-bottom: 1px solid #eee;'>
                    <td style='padding: 10px;'>{$c['id']}</td>
                    <td style='padding: 10px;'>{$c['nome']}</td>
                    <td style='padding: 10px;'>{$c['cpf']}</td>
                    <td style='padding: 10px;'>{$c['email']}</td>
                    <td style='padding: 10px;'>{$c['telefone']}</td>
                    <td style='padding: 10px;'>{$c['endereco']}</td>
                    <td style='padding: 10px;'>
                        <a href='editar_cliente.php?id={$c['id']}' style='color: #007bff; text-decoration: none; font-weight: bold;'>Editar</a> | 
                        <a href='excluir_cliente.php?id={$c['id']}' style='color: #dc3545; text-decoration: none; font-weight: bold;'>Excluir</a>
                    </td>
                  </tr>";
        }
    }
    echo "</table>";
}
?>
