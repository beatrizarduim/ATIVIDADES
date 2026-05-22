<?php
// cadastro_contato.php — formulário e inserção de novos contatos

// Tarefa 17: Incluindo arquivos de configuração e conexão
require_once "config.php";
include      "cabecalho.php";

$erro = ""; // Variável para guardar mensagens de validação

// Tarefa 19: Implementando o processamento do formulário via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    // Tarefa 20: Validação básica (nome e e-mail obrigatórios)
    if (empty($nome) || empty($email)) {
        $erro = "Por favor, preencha os campos obrigatórios: Nome e E-mail.";
    } else {
        // Inserção segura usando Prepared Statements para evitar SQL Injection
        $stmt = $pdo->prepare(
            'INSERT INTO contatos (nome, email, telefone) VALUES (?, ?, ?)'
        );
        $stmt->execute([$nome, $email, $telefone]);
        
        // Redireciona para a página principal após salvar
        header('Location: index.php');
        exit;
    }
}
?>

<div style="max-width: 500px; margin: 20px auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px;">
    <h2>Cadastrar Novo Contato</h2>

    <?php if (!empty($erro)): ?>
        <p style="color: red; font-weight: bold;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <div style="margin-bottom: 15px;">
            <label for="nome" style="display: block; margin-bottom: 5px; font-weight: bold;">Nome *</label>
            <input type="text" id="nome" name="nome" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="email" style="display: block; margin-bottom: 5px; font-weight: bold;">E-mail *</label>
            <input type="email" id="email" name="email" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="telefone" style="display: block; margin-bottom: 5px; font-weight: bold;">Telefone</label>
            <input type="text" id="telefone" name="telefone" placeholder="(00) 00000-0000" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <button type="submit" style="background-color: #007BFF; color: white; border: none; padding: 10px 15px; cursor: pointer; border-radius: 4px; font-weight: bold;">
            Salvar Contato
        </button>
        
        <a href="index.php" style="margin-left: 10px; color: #555; text-decoration: none;">Voltar</a>
    </form>
</div>

<?php
// Inclui o rodapé do sistema
include "rodape.php";
?>