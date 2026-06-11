<?php
?>
<div style="font-family: Arial, sans-serif; padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Lista de Contatos</h2>
        <a href="index.php?classe=contato&acao=cadastrar" style="background-color: #28a745; color: white; text-decoration: none; padding: 10px 15px; font-weight: bold; border-radius: 4px;">+ Adicionar Novo Contato</a>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
            <tr style="background-color: #f2f2f2; border-bottom: 2px solid #dee2e6; text-align: left;">
                <th style="padding: 12px; border: 1px solid #dee2e6; width: 50px;">#</th>
                <th style="padding: 12px; border: 1px solid #dee2e6;">Nome</th>
                <th style="padding: 12px; border: 1px solid #dee2e6;">E-mail</th>
                <th style="padding: 12px; border: 1px solid #dee2e6;">Telefone</th>
                <th style="padding: 12px; border: 1px solid #dee2e6; width: 150px; text-align: center;">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($listaContatos)): ?>
                <?php foreach ($listaContatos as $contato): ?>
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= $contato->getId(); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($contato->getNome()); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($contato->getEmail()); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($contato->getTelefone()); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6; text-align: center;">
                            <a href="index.php?classe=contato&acao=editar&id=<?= $contato->getId(); ?>" style="color: #007bff; text-decoration: none; font-weight: bold; margin-right: 10px;">Editar</a>
                            <a href="index.php?classe=contato&acao=excluir&id=<?= $contato->getId(); ?>" onclick="return confirm('Tem certeza que deseja excluir o contato <?= htmlspecialchars($contato->getNome()); ?>?');" style="color: #dc3545; text-decoration: none; font-weight: bold;">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="padding: 20px; text-align: center; color: #6c757d;">Nenhum contato cadastrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>