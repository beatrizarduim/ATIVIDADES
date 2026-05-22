<?php
// excluir_cliente.php
require_once "config.php";
include "cabecalho.php";

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: clientes.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM clientes WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: clientes.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM clientes WHERE id = ?');
$stmt->execute([$id]);
$cliente = $stmt->fetch();
if (!$cliente) { header('Location: clientes.php'); exit; }
?>
<div style="max-width: 500px; margin: auto; padding: 20px; border: 1px solid #dc3545; background-color: #f8d7da;">
    <h2 style="color: #721c24;">⚠️ Confirmar Exclusão</h2>
    <p>Deseja excluir o cliente <strong><?php echo htmlspecialchars($cliente['nome']); ?></strong> (CPF: <?php echo htmlspecialchars($cliente['cpf']); ?>)?</p>
    <form action="" method="POST">
        <button type="submit" style="background-color: #dc3545; color: white; border: none; padding: 10px 15px; cursor: pointer; font-weight: bold;">Sim, Excluir</button>
        <a href="clientes.php" style="margin-left: 10px;">Cancelar</a>
    </form>
</div>
<?php include "rodape.php"; ?>