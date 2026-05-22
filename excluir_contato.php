<?php
// excluir_contato.php — exclusão segura com confirmação
require_once "config.php";
include "cabecalho.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

// Se o usuário clicou no botão "Confirmar Exclusão" (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM contatos WHERE id = ?');
    $stmt->execute([$id]);
    
    header('Location: index.php');
    exit;
}

// Busca o contato para mostrar na tela de confirmação (GET)
$stmt = $pdo->prepare('SELECT * FROM contatos WHERE id = ?');
$stmt->execute([$id]);
$contato = $stmt->fetch();

if (!$contato) {
    header('Location: index.php');
    exit;
}
?>

<div style="max-width: 500px; margin: 20px auto; padding: 20px; border: 1px solid #dc3545; border-radius: 5px; background-color: #f8d7da;">
    <h2 style="color: #721c24;">⚠️ Confirmar Exclusão</h2>
    <p style="color: #721c24;">Tem certeza de que deseja excluir o contato abaixo? Esta ação não pode ser desfeita.</p>
    
    <ul style="font-weight: bold;">
        <li>Nome: <?php echo htmlspecialchars($contato['nome']); ?></li>
        <li>E-mail: <?php echo htmlspecialchars($contato['email']); ?></li>
    </ul>

    <form action="" method="POST" style="margin-top: 20px;">
        <button type="submit" style="background-color: #dc3545; color: white; border: none; padding: 10px 15px; cursor: pointer; font-weight: bold; border-radius: 4px;">Sim, Excluir Contato</button>
        <a href="index.php" style="margin-left: 10px; color: #555; text-decoration: none; font-weight: bold;">Cancelar</a>
    </form>
</div>

<?php include "rodape.php"; ?>