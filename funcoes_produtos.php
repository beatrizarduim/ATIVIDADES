<?php
// funcoes_produtos.php — Funções para o módulo de produtos

// Procura todos os produtos na base de dados
function obterProdutos($pdo) {
    $stmt = $pdo->query("SELECT * FROM produtos");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Monta a tabela de exibição dos produtos com imagens e ações reais
function exibirTabelaProdutos($produtos) {
    echo "<table style='width: 100%; border-collapse: collapse; margin-top: 15px;'>";
    echo "<tr style='background-color: #e9ecef; text-align: left;'>
            <th style='padding: 10px; border-bottom: 2px solid #ccc; width: 80px;'>Imagem</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>Produto</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>Preço</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>Estoque</th>
            <th style='padding: 10px; border-bottom: 2px solid #ccc;'>Ações</th>
          </tr>";

    if (empty($produtos)) {
        echo "<tr><td colspan='5' style='text-align: center; padding: 15px;'>Nenhum produto cadastrado.</td></tr>";
    } else {
        foreach ($produtos as $p) {
            // Tarefa 34: Formatação de Moeda (R$ X.XXX,XX)
            $precoFormatado = "R$ " . number_format($p['preco'], 2, ',', '.');
            
            // Verifica se o produto tem imagem, senão usa um placeholder cinzento
            $foto = !empty($p['imagem']) ? "uploads/" . $p['imagem'] : "https://via.placeholder.com/60?text=Sem+Foto";

            echo "<tr style='border-bottom: 1px solid #eee;'>
                    <td style='padding: 10px;'>
                        <img src='{$foto}' style='width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;'>
                    </td>
                    <td style='padding: 10px;'>
                        <strong>{$p['nome']}</strong><br>
                        <small style='color: #666;'>{$p['descricao']}</small>
                    </td>
                    <td style='padding: 10px; font-weight: bold; color: #28a745;'>{$precoFormatado}</td>
                    <td style='padding: 10px;'>{$p['estoque']} un.</td>
                    <td style='padding: 10px;'>
                        <a href='editar_produto.php?id={$p['id']}' style='color: #007bff; text-decoration: none; font-weight: bold;'>Editar</a> | 
                        <a href='excluir_produto.php?id={$p['id']}' style='color: #dc3545; text-decoration: none; font-weight: bold;'>Excluir</a>
                    </td>
                  </tr>";
        }
    }
    echo "</table>";
}
?>