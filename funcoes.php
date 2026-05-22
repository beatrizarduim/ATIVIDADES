<?php
// funcoes.php — Funções auxiliares do sistema

/**
 * Função para buscar os contatos no banco de dados
 * (Resolve o Fatal Error)
 */
function obterContatos($pdo) {
    $stmt = $pdo->query("SELECT * FROM contatos");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Função para exibir a tabela HTML com os botões de Ações
 * (Resolve o visual quebrado)
 */
function exibirTabelaContatos($contatos) {
    echo "<table style='width: 100%; border-collapse: collapse; margin-top: 15px;'>";
    echo "<tr style='background-color: #e9ecef; text-align: left;'>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>#</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>Nome</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>E-mail</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>Telefone</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>Ações</th>
          </tr>";

    if (empty($contatos)) {
        echo "<tr><td colspan='5' style='text-align: center; padding: 15px;'>Nenhum contato encontrado.</td></tr>";
    } else {
        foreach ($contatos as $c) {
            echo "<tr style='border-bottom: 1px solid #eee;'>
                    <td style='padding: 10px;'>{$c['id']}</td>
                    <td style='padding: 10px;'>{$c['nome']}</td>
                    <td style='padding: 10px;'>{$c['email']}</td>
                    <td style='padding: 10px;'>{$c['telefone']}</td>
                    <td style='padding: 10px;'>
                        <a href='editar_contato.php?id={$c['id']}' style='color: #007bff; text-decoration: none; font-weight: bold;'>Editar</a> | 
                        <a href='excluir_contato.php?id={$c['id']}' style='color: #dc3545; text-decoration: none; font-weight: bold;'>Excluir</a>
                    </td>
                  </tr>";
        }
    }
    echo "</table>";
}
?>