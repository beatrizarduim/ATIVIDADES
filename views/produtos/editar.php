<div style="max-width: 500px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background: #fff; color: #333;">
    <h2>Editar Produto</h2>
    <?php if (!empty($erro)): ?> <p style="color: red; font-weight: bold;"><?= $erro ?></p> <?php endif; ?>
    <form action="index.php?classe=produto&acao=atualizar&id=<?= $produto->getId() ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="imagem_atual" value="<?= htmlspecialchars($produto->getImagem()) ?>">
        <div style="margin-bottom: 10px;"><label>Nome do Produto *</label><br><input type="text" name="nome" value="<?= htmlspecialchars($produto->getNome()) ?>" style="width: 100%; padding: 8px;" required></div>
        <div style="margin-bottom: 10px;"><label>Descrição</label><br><textarea name="descricao" rows="3" style="width: 100%; padding: 8px;"><?= htmlspecialchars($produto->getDescricao()) ?></textarea></div>
        <div style="margin-bottom: 10px;"><label>Preço (R$) *</label><br><input type="number" name="preco" step="0.01" min="0.01" value="<?= htmlspecialchars($produto->getPreco()) ?>" style="width: 100%; padding: 8px;" required></div>
        <div style="margin-bottom: 10px;"><label>Estoque *</label><br><input type="number" name="estoque" min="0" value="<?= htmlspecialchars($produto->getEstoque()) ?>" style="width: 100%; padding: 8px;" required></div>
        <div style="margin-bottom: 10px;">
            <label>Imagem Atual:</label><br>
            <?php if($produto->getImagem()): ?>
                <img src="uploads/<?= htmlspecialchars($produto->getImagem()) ?>" style="max-width: 100px; height: auto; margin: 5px 0;"><br>
            <?php else: ?><span>Nenhuma imagem cadastrada.</span><br><?php endif; ?>
            <label>Substituir Imagem (Opcional)</label><br><input type="file" name="imagem" accept=".jpg, .jpeg, .png, .webp">
        </div>
        <button type="submit" style="background-color: #007BFF; color: white; border: none; padding: 10px 15px; font-weight: bold; border-radius: 4px; cursor: pointer;">Atualizar Produto</button>
        <a href="index.php?classe=produto&acao=listar" style="margin-left: 10px; color: #666;">Cancelar</a>
    </form>
</div>