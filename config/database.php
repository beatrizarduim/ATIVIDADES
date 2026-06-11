<?php

class Database {
    private static $conexao = null;

    public static function getConexao() {
        if (self::$conexao === null) {
            try {
                $host    = 'localhost';
                $dbname  = 'agenda';
                $usuario = 'root';
                $senha   = '';

                $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
                
                self::$conexao = new PDO($dsn, $usuario, $senha, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                die("Erro crítico de conexão com o banco de dados: " . $e->getMessage());
            }
        }
        return self::$conexao;
    }
}