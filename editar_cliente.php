<?php
// editar_cliente.php
require_once "config.php";
include "cabecalho.php";

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: clientes.php'); exit; }

$erro = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    if (empty($nome) || empty($email) || empty($cpf)) {
        $erro = "Nome, CPF e E-mail são obrigatórios.";
    } elseif (strlen($cpf) !== 14) {
        $erro = "Formato de CPF inválido. Use a máscara 000.000.000-00.";
    } else {
        $stmt = $pdo->prepare('UPDATE clientes SET nome=?, cpf=?, email=?, telefone=?, endereco=? WHERE id=?');
        $stmt->execute([$nome, $cpf, $email, $telefone, $endereco, $id]);
        header('Location: clientes.php');
        exit;
    }
}

$stmt = $pdo->prepare('SELECT * FROM clientes WHERE id = ?');
$stmt->execute([$id]);
$cliente = $stmt->fetch();
if (!$cliente) { header('Location: clientes.php'); exit; }
?>
<div style="max-width: 500px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px;">
    <h2>Editar Cliente</h2>
    <?php if (!empty($erro)): ?> <p style="color: red;"><?php echo $erro; ?></p> <?php endif; ?>
    <form action="" method="POST">
        <input type="text" name="nome" value="<?php echo htmlspecialchars($cliente['nome']); ?>" style="width: 100%; margin-bottom:10px; padding: 8px;">
        <input type="text" name="cpf" value="<?php echo htmlspecialchars($cliente['cpf']); ?>" maxlength="14" style="width: 100%; margin-bottom:10px; padding: 8px;">
        <input type="email" name="email" value="<?php echo htmlspecialchars($cliente['email']); ?>" style="width: 100%; margin-bottom:10px; padding: 8px;">
        <input type="text" name="telefone" value="<?php echo htmlspecialchars($cliente['telefone']); ?>" style="width: 100%; margin-bottom:10px; padding: 8px;">
        <input type="text" name="endereco" value="<?php echo htmlspecialchars($cliente['endereco']); ?>" style="width: 100%; margin-bottom:15px; padding: 8px;">
        <button type="submit" style="background-color: #ffc107; padding: 10px 15px; border: none; font-weight: bold;">Atualizar</button>
        <a href="clientes.php" style="margin-left: 10px; color: #555; text-decoration: none;">Cancelar</a>
    </form>
</div>
<?php include "rodape.php"; ?>