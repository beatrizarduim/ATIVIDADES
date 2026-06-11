<div style="max-width: 500px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background: #fff; color: #333;">
    <h2>Editar Cliente</h2>
    <?php if (!empty($erro)): ?> <p style="color: red; font-weight: bold;"><?= $erro ?></p> <?php endif; ?>
    <form action="index.php?classe=cliente&acao=atualizar&id=<?= $cliente->getId() ?>" method="POST">
        <div style="margin-bottom: 10px;"><label>Nome *</label><br><input type="text" name="nome" value="<?= htmlspecialchars($cliente->getNome()) ?>" style="width: 100%; padding: 8px;" required></div>
        <div style="margin-bottom: 10px;"><label>CPF *</label><br><input type="text" name="cpf" maxlength="14" value="<?= htmlspecialchars($cliente->getCpf()) ?>" style="width: 100%; padding: 8px;" required></div>
        <div style="margin-bottom: 10px;"><label>E-mail *</label><br><input type="email" name="email" value="<?= htmlspecialchars($cliente->getEmail()) ?>" style="width: 100%; padding: 8px;" required></div>
        <div style="margin-bottom: 10px;"><label>Telefone</label><br><input type="text" name="telefone" value="<?= htmlspecialchars($cliente->getTelefone()) ?>" style="width: 100%; padding: 8px;"></div>
        <div style="margin-bottom: 10px;"><label>Endereço</label><br><input type="text" name="endereco" value="<?= htmlspecialchars($cliente->getEndereco()) ?>" style="width: 100%; padding: 8px;"></div>
        <button type="submit" style="background-color: #007BFF; color: white; border: none; padding: 10px 15px; font-weight: bold; border-radius: 4px; cursor: pointer;">Atualizar</button>
        <a href="index.php?classe=cliente&acao=listar" style="margin-left: 10px; color: #666;">Cancelar</a>
    </form>
</div>