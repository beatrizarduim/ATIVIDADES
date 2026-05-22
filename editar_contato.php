<?php
// editar_contato.php — edição de contato existente
require_once "config.php";
include "cabecalho.php";

$id = $_GET['id'] ?? null;
$erro = "";

// Se não tiver ID na URL, volta para o index
if (!$id) {
    header('Location: index.php');
    exit;
}

// Processa a ATUALIZAÇÃO quando o formulário for enviado (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if (empty($nome) || empty($email)) {
        $erro = "Nome e E-mail são obrigatórios.";
    } else {
        $stmt = $pdo->prepare('UPDATE contatos SET nome = ?, email = ?, telefone = ? WHERE id = ?');
        $stmt->execute([$nome, $email, $telefone, $id]);
        
        header('Location: index.php');
        exit;
    }
}

// Busca o contato atual no banco para PREENCHER O FORMULÁRIO (GET)
$stmt = $pdo->prepare('SELECT * FROM contatos WHERE id = ?');
$stmt->execute([$id]);
$contato = $stmt->fetch();

// Se o ID passado não existir no banco, volta pro index
if (!$contato) {
    header('Location: index.php');
    exit;
}
?>

<div style="max-width: 500px; margin: 20px auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px;">
    <h2>Editar Contato</h2>

    <?php if (!empty($erro)): ?>
        <p style="color: red; font-weight: bold;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Nome *</label>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($contato['nome']); ?>" style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">E-mail *</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($contato['email']); ?>" style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Telefone</label>
            <input type="text" name="telefone" value="<?php echo htmlspecialchars($contato['telefone']); ?>" style="width: 100%; padding: 8px;">
        </div>

        <button type="submit" style="background-color: #ffc107; color: black; border: none; padding: 10px 15px; cursor: pointer; font-weight: bold;">Atualizar Contato</button>
        <a href="index.php" style="margin-left: 10px; color: #555; text-decoration: none;">Cancelar</a>
    </form>
</div>

<?php include "rodape.php"; ?>