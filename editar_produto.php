<?php
// editar_produto.php — Edição de dados e imagem do produto
require_once "config.php";
include "cabecalho.php";

$id = $_GET['id'] ?? null;
if (!$id) { 
    header('Location: produtos.php'); 
    exit; 
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = floatval($_POST['preco'] ?? 0);
    $estoque = intval($_POST['estoque'] ?? 0);

    if (empty($nome)) {
        $erro = "O nome do produto é obrigatório.";
    } elseif ($preco <= 0) {
        $erro = "O preço deve ser maior que zero.";
    } elseif ($estoque < 0) {
        $erro = "O estoque não pode ser negativo.";
    } else {
        
        // Pega a imagem atual caso o usuário não envie uma nova
        $nomeArquivo = $_POST['imagem_atual'] ?? null;

        // Se uma nova foto foi enviada, processa o upload
        if (!empty($_FILES['imagem']['name'])) {
            $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $permitidos = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array(strtolower($extensao), $permitidos)) {
                $erro = 'Tipo de imagem inválido. Use JPG, PNG ou WEBP.';
            } else {
                // Remove a foto antiga da pasta física para não acumular lixo
                if (!empty($nomeArquivo) && file_exists('uploads/' . $nomeArquivo)) {
                    unlink('uploads/' . $nomeArquivo);
                }
                // Gera o novo nome
                $nomeArquivo = uniqid('prod_') . '.' . $extensao;
                move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeArquivo);
            }
        }

        if (empty($erro)) {
            $stmt = $pdo->prepare('UPDATE produtos SET nome=?, descricao=?, preco=?, estoque=?, imagem=? WHERE id=?');
            $stmt->execute([$nome, $descricao, $preco, $estoque, $nomeArquivo, $id]);
            
            header('Location: produtos.php');
            exit;
        }
    }
}

// Carrega os dados atuais do produto para o formulário
$stmt = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
$stmt->execute([$id]);
$produto = $stmt->fetch();

if (!$produto) { 
    header('Location: produtos.php'); 
    exit; 
}
?>

<div style="max-width: 500px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background-color: #fff;">
    <h2>Editar Produto</h2>

    <?php if (!empty($erro)): ?>
        <p style="color: red; font-weight: bold; background: #ffe6e6; padding: 10px; border-radius: 4px;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="imagem_atual" value="<?php echo htmlspecialchars($produto['imagem'] ?? ''); ?>">

        <div style="margin-bottom: 10px;">
            <label>Nome do Produto *</label><br>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 10px;">
            <label>Descrição</label><br>
            <textarea name="descricao" rows="3" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"><?php echo htmlspecialchars($produto['descricao']); ?></textarea>
        </div>

        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
            <div style="flex: 1;">
                <label>Preço (R$) *</label><br>
                <input type="number" name="preco" step="0.01" min="0.01" value="<?php echo htmlspecialchars($produto['preco']); ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            <div style="flex: 1;">
                <label>Estoque *</label><br>
                <input type="number" name="estoque" min="0" value="<?php echo htmlspecialchars($produto['estoque']); ?>" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
        </div>

        <div style="margin-bottom: 20px; padding: 15px; border: 1px dashed #999; background: #f9f9f9; border-radius: 4px;">
            <label>Substituir Imagem (Opcional)</label><br>
            <input type="file" name="imagem" accept=".jpg, .jpeg, .png, .webp" style="margin-top: 10px;">
        </div>

        <button type="submit" style="background-color: #ffc107; color: black; border: none; padding: 10px 15px; font-weight: bold; border-radius: 4px; cursor: pointer;">Atualizar Produto</button>
        <a href="produtos.php" style="margin-left: 10px; color: #555; text-decoration: none;">Cancelar</a>
    </form>
</div>

<?php include "rodape.php"; ?>