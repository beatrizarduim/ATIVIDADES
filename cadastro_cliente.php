<?php
// cadastro_cliente.php
require_once "config.php";
include "cabecalho.php";

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    // Validação de campos vazios e máscara de CPF
    if (empty($nome) || empty($email) || empty($cpf)) {
        $erro = "Nome, CPF e E-mail são obrigatórios.";
    } elseif (strlen($cpf) !== 14) {
        $erro = "Formato de CPF inválido. Use a máscara 000.000.000-00.";
    } else {
        $stmt = $pdo->prepare('INSERT INTO clientes (nome, cpf, email, telefone, endereco) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$nome, $cpf, $email, $telefone, $endereco]);
        
        header('Location: clientes.php');
        exit;
    }
}
?>

<div style="max-width: 500px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px;">
    <h2>Cadastrar Novo Cliente</h2>

    <?php if (!empty($erro)): ?>
        <p style="color: red; font-weight: bold;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <div style="margin-bottom: 10px;"><label>Nome *</label><br><input type="text" name="nome" style="width: 100%; padding: 8px;"></div>
        <div style="margin-bottom: 10px;"><label>CPF * (000.000.000-00)</label><br><input type="text" name="cpf" maxlength="14" placeholder="123.456.789-00" style="width: 100%; padding: 8px;"></div>
        <div style="margin-bottom: 10px;"><label>E-mail *</label><br><input type="email" name="email" style="width: 100%; padding: 8px;"></div>
        <div style="margin-bottom: 10px;"><label>Telefone</label><br><input type="text" name="telefone" style="width: 100%; padding: 8px;"></div>
        <div style="margin-bottom: 15px;"><label>Endereço</label><br><input type="text" name="endereco" style="width: 100%; padding: 8px;"></div>

        <button type="submit" style="background-color: #007bff; color: white; border: none; padding: 10px 15px; font-weight: bold; cursor: pointer;">Salvar Cliente</button>
        <a href="clientes.php" style="margin-left: 10px; color: #555; text-decoration: none;">Voltar</a>
    </form>
</div>

<?php include "rodape.php"; ?>