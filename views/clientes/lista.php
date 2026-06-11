<?php
?>
<div style="font-family: Arial, sans-serif; padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Lista de Clientes</h2>
        <a href="index.php?classe=cliente&acao=cadastrar" style="background-color: #28a745; color: white; text-decoration: none; padding: 10px 15px; font-weight: bold; border-radius: 4px;">+ Adicionar Novo Cliente</a>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
            <tr style="background-color: #f2f2f2; border-bottom: 2px solid #dee2e6; text-align: left;">
                <th style="padding: 12px; border: 1px solid #dee2e6; width: 50px;">#</th>
                <th style="padding: 12px; border: 1px solid #dee2e6;">Nome</th>
                <th style="padding: 12px; border: 1px solid #dee2e6;">CPF</th>
                <th style="padding: 12px; border: 1px solid #dee2e6;">E-mail</th>
                <th style="padding: 12px; border: 1px solid #dee2e6;">Telefone</th>
                <th style="padding: 12px; border: 1px solid #dee2e6;">Endereço</th>
                <th style="padding: 12px; border: 1px solid #dee2e6; width: 150px; text-align: center;">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($listaClientes)): ?>
                <?php foreach ($listaClientes as $cliente): ?>
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= $cliente->getId(); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($cliente->getNome()); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($cliente->getCpf()); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($cliente->getEmail()); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($cliente->getTelefone()); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6;"><?= htmlspecialchars($cliente->getEndereco()); ?></td>
                        <td style="padding: 12px; border: 1px solid #dee2e6; text-align: center;">
                            <a href="index.php?classe=cliente&acao=editar&id=<?= $cliente->getId(); ?>" style="color: #007bff; text-decoration: none; font-weight: bold; margin-right: 10px;">Editar</a>
                            <a href="index.php?classe=cliente&acao=excluir&id=<?= $cliente->getId(); ?>" onclick="return confirm('Tem certeza que deseja excluir o cliente <?= htmlspecialchars($cliente->getNome()); ?>?');" style="color: #dc3545; text-decoration: none; font-weight: bold;">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="padding: 20px; text-align: center; color: #6c757d;">Nenhum cliente cadastrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>