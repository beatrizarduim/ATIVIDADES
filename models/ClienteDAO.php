<?php
// models/ClienteDAO.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Cliente.php';

class ClienteDAO {
    private $db;

    public function __construct() {
        $this->db = Database::getConexao();
    }

    public function readAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM clientes ORDER BY nome");
            $clientes = [];
            foreach ($stmt->fetchAll() as $row) {
                $clientes[] = new Cliente($row['nome'], $row['cpf'], $row['email'], $row['telefone'], $row['endereco'], $row['id']);
            }
            return $clientes;
        } catch (PDOException $e) {
            error_log("Erro no ClienteDAO (readAll): " . $e->getMessage());
            return [];
        }
    }

    public function readById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM clientes WHERE id = ?");
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            return $row ? new Cliente($row['nome'], $row['cpf'], $row['email'], $row['telefone'], $row['endereco'], $row['id']) : null;
        } catch (PDOException $e) {
            error_log("Erro no ClienteDAO (readById): " . $e->getMessage());
            return null;
        }
    }

    public function create(Cliente $c) {
        try {
            $stmt = $this->db->prepare("INSERT INTO clientes (nome, cpf, email, telefone, endereco) VALUES (?, ?, ?, ?, ?)");
            return $stmt->execute([$c->getNome(), $c->getCpf(), $c->getEmail(), $c->getTelefone(), $c->getEndereco()]);
        } catch (PDOException $e) {
            error_log("Erro no ClienteDAO (create): " . $e->getMessage());
            return false;
        }
    }

    public function update(Cliente $c) {
        try {
            $stmt = $this->db->prepare("UPDATE clientes SET nome = ?, cpf = ?, email = ?, telefone = ?, endereco = ? WHERE id = ?");
            return $stmt->execute([$c->getNome(), $c->getCpf(), $c->getEmail(), $c->getTelefone(), $c->getEndereco(), $c->getId()]);
        } catch (PDOException $e) {
            error_log("Erro no ClienteDAO (update): " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM clientes WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Erro no ClienteDAO (delete): " . $e->getMessage());
            return false;
        }
    }
}