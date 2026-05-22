<?php
// cadastro_produto.php — Cadastro de produtos com upload de imagem seguro
require_once "config.php";
include "cabecalho.php";

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = floatval($_POST['preco'] ?? 0); 
    $estoque = intval($_POST['estoque'] ?? 0);
    $nomeArquivo = null;

    // Tarefa 38: Validações numéricas rígidas
    if (empty($nome)) {
        $erro = "O nome do produto é obrigatório.";
    } elseif ($preco <= 0) {
        $erro = "O preço deve ser um número positivo (maior que zero).";
    } elseif ($estoque < 0) {
        $erro = "O estoque não pode ser um número negativo.";
    } else {
        
        // Tarefas 36 e 39: Processamento e segurança no Upload de Imagem
        if (!empty($_FILES['imagem']['name'])) {
            $extensao  = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $permitidos = ['jpg', 'jpeg', 'png', 'webp'];

            // Valida o tipo do arquivo por extensão
            if (!in_array(strtolower($extensao), $permitidos)) {
                $erro = 'Tipo de imagem não permitido. Use apenas JPG, PNG ou WEBP.';
            } else {
                // Segurança: Salva o arquivo com um nome único gerado pelo servidor
                $nomeArquivo = uniqid('prod_') . '.' . $extensao;
                
                // Move o arquivo temporário para a pasta física 'uploads/'
                move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeArquivo);
            }
        }

        // Se passou em todas as validações, grava no banco de dados
        if (empty($erro)) {
            $stmt = $pdo->prepare('INSERT INTO produtos (nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$nome, $descricao, $preco, $estoque, $nomeArquivo]);
            
            // Redireciona de volta para a lista de produtos
            header('Location: produtos.php');
            exit;
        }
    }
}
?>

<div style="max-width: 500px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background-color: #fff;">
    <h2>Cadastrar Produto</h2>

    <?php if (!empty($erro)): ?>
        <p style="color: red; font-weight: bold; background: #ffe6e6; padding: 10px; border-radius: 4px;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        
        <div style="margin-bottom: 10px;">
            <label>Nome do Produto *</label><br>
            <input type="text" name="nome" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 10px;">
            <label>Descrição</label><br>
            <textarea name="descricao" rows="3" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
        </div>

        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
            <div style="flex: 1;">
                <label>Preço (R$) *</label><br>
                <input type="number" name="preco" step="0.01" min="0.01" placeholder="0.00" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            <div style="flex: 1;">
                <label>Estoque *</label><br>
                <input type="number" name="estoque" min="0" placeholder="0" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
        </div>

        <div style="margin-bottom: 20px; padding: 15px; border: 1px dashed #999; background: #f9f9f9; border-radius: 4px;">
            <label>Imagem do Produto</label><br>
            <input type="file" name="imagem" accept=".jpg, .jpeg, .png, .webp" style="margin-top: 10px;">
        </div>

        <button type="submit" style="background-color: #007bff; color: white; border: none; padding: 10px 15px; font-weight: bold; border-radius: 4px; cursor: pointer;">Salvar Produto</button>
        <a href="produtos.php" style="margin-left: 10px; color: #555; text-decoration: none;">Voltar</a>
    </form>
</div>

<?php include "rodape.php"; ?>