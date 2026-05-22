<?php
// config.php — configurações do banco de dados

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Lembre-se de ajustar para a sua senha do MySQL
define('DB_NAME', 'agenda');

try {
    // Conexão real via PDO com charset utf8 para evitar problemas de acentuação
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    // Configura o PDO para lançar exceções em caso de erros
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}