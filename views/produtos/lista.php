<?php
?>
<div style="font-family: Arial, sans-serif; padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Lista de Produtos</h2>
        <a href="index.php?classe=produto&acao=cadastrar" style="background-color: #28a745; color: white; text-decoration: none; padding: 10px 15px; font-weight: bold; border-radius: 4px;">+ Adicionar Novo Produto</a>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
            <tr style="background-color: #f2f2f2; border-bottom: 2px solid #dee2e6; text-align: left;">
                <th style="padding: 12px; border: 1px solid #dee2e6; width: 50px;">#</th>
                <th style="padding: 12px; border: 1px solid #dee2e6; width: 80px; text-align: center;">Imagem</th>
                <th style="padding: 12px; border: 1px solid #dee2e6;">Nome</th>
                <th style="padding: 12px; border: 1px solid #dee2e6;">Descrição</th>
                <th style="padding: 12px; border: 1px solid #dee2e6;">Preço</th>
                <th style="padding: 12px; border: 1px solid #dee2e6;">Estoque</th>
                <th style="padding: 12px; border: 1px solid #dee2e6; width: 150px; text-align: center;">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($listaProdutos)): ?>
                <?php foreach ($listaProdutos as $produto): ?>
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= $produto->getId(); ?></td>
                        <td style="padding: 6px; border: 1px solid #dee2e6; text-align: center;">
                            <?php if ($produto->getImagem()): ?>
                                <img src="uploads/<?= $produto->getImagem(); ?>" alt="Imagem do produto" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <div style="width: 50px; height: 50px; background-color: #e9ecef; display: flex; align-items: center; justify-content: center; border-radius: 4px; font-size: 10px; color: #6c757d;">Sem foto</div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($produto->getNome()); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($produto->getDescricao()); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;">R$ <?= number_format($produto->getPreco(), 2, ',', '.'); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= $produto->getEstoque(); ?> un</td>
                        <td style="padding: 12px; border: 1px solid #dee2e6; text-align: center;">
                            <a href="index.php?classe=produto&acao=editar&id=<?= $produto->getId(); ?>" style="color: #007bff; text-decoration: none; font-weight: bold; margin-right: 10px;">Editar</a>
                            <a href="index.php?classe=produto&acao=excluir&id=<?= $produto->getId(); ?>" onclick="return confirm('Tem certeza que deseja excluir o produto <?= htmlspecialchars($produto->getNome()); ?>?');" style="color: #dc3545; text-decoration: none; font-weight: bold;">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="padding: 20px; text-align: center; color: #6c757d;">Nenhum produto cadastrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>