<?php
// excluir_produto.php — Confirmação e exclusão segura de produtos
require_once "config.php";
include "cabecalho.php";

$id = $_GET['id'] ?? null;
if (!$id) { 
    header('Location: produtos.php'); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Busca o produto antes de deletar para saber o nome da imagem
    $stmt = $pdo->prepare('SELECT imagem FROM produtos WHERE id = ?');
    $stmt->execute([$id]);
    $produto = $stmt->fetch();

    // Se o produto tiver uma imagem salva, apaga o arquivo físico da pasta uploads
    if ($produto && !empty($produto['imagem'])) {
        $caminhoFoto = 'uploads/' . $produto['imagem'];
        if (file_exists($caminhoFoto)) {
            unlink($caminhoFoto);
        }
    }

    // Deleta o registro do banco de dados
    $stmt = $pdo->prepare('DELETE FROM produtos WHERE id = ?');
    $stmt->execute([$id]);
    
    header('Location: produtos.php');
    exit;
}

// Busca os dados do produto para exibir na tela de confirmação
$stmt = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
$stmt->execute([$id]);
$produto = $stmt->fetch();

if (!$produto) { 
    header('Location: produtos.php'); 
    exit; 
}
?>

<div style="max-width: 500px; margin: auto; padding: 20px; border: 1px solid #dc3545; background-color: #f8d7da; border-radius: 5px; color: #721c24;">
    <h2>⚠️ Confirmar Exclusão de Produto</h2>
    <p>Tem certeza que deseja remover o produto <strong><?php echo htmlspecialchars($produto['nome']); ?></strong> do estoque?</p>
    
    <form action="" method="POST" style="margin-top: 20px;">
        <button type="submit" style="background-color: #dc3545; color: white; border: none; padding: 10px 15px; font-weight: bold; border-radius: 4px; cursor: pointer;">Sim, Excluir</button>
        <a href="produtos.php" style="margin-left: 15px; color: #333; font-weight: bold; text-decoration: none;">Cancelar</a>
    </form>
</div>

<?php include "rodape.php"; ?>
