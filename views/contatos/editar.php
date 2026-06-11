<div style="max-width: 500px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background: #fff; color: #333;">
    <h2>Editar Contato</h2>
    <?php if (!empty($erro)): ?> <p style="color: red; font-weight: bold;"><?= $erro ?></p> <?php endif; ?>
    <form action="index.php?classe=contato&acao=atualizar&id=<?= $contato->getId() ?>" method="POST">
        <div style="margin-bottom: 10px;"><label>Nome *</label><br><input type="text" name="nome" value="<?= htmlspecialchars($contato->getNome()) ?>" style="width: 100%; padding: 8px;" required></div>
        <div style="margin-bottom: 10px;"><label>E-mail *</label><br><input type="email" name="email" value="<?= htmlspecialchars($contato->getEmail()) ?>" style="width: 100%; padding: 8px;" required></div>
        <div style="margin-bottom: 10px;"><label>Telefone</label><br><input type="text" name="telefone" value="<?= htmlspecialchars($contato->getTelefone()) ?>" style="width: 100%; padding: 8px;"></div>
        <button type="submit" style="background-color: #007BFF; color: white; border: none; padding: 10px 15px; font-weight: bold; border-radius: 4px; cursor: pointer;">Atualizar</button>
        <a href="index.php?classe=contato&acao=listar" style="margin-left: 10px; color: #666;">Cancelar</a>
    </form>
</div>