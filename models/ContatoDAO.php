<?php
// models/ContatoDAO.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Contato.php';

class ContatoDAO {
    private $db;

    public function __construct() {
        $this->db = Database::getConexao();
    }

    public function readAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM contatos ORDER BY nome");
            $contatos = [];
            foreach ($stmt->fetchAll() as $row) {
                $contatos[] = new Contato($row['nome'], $row['email'], $row['telefone'], $row['id']);
            }
            return $contatos;
        } catch (PDOException $e) {
            error_log("Erro no ContatoDAO (readAll): " . $e->getMessage());
            return [];
        }
    }

    public function readById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM contatos WHERE id = ?");
            $stmt->execute([$id]); 
            $row = $stmt->fetch();
            return $row ? new Contato($row['nome'], $row['email'], $row['telefone'], $row['id']) : null;
        } catch (PDOException $e) {
            error_log("Erro no ContatoDAO (readById): " . $e->getMessage());
            return null;
        }
    }

    public function create(Contato $c) {
        try {
            $stmt = $this->db->prepare("INSERT INTO contatos (nome, email, telefone) VALUES (?, ?, ?)");
            return $stmt->execute([$c->getNome(), $c->getEmail(), $c->getTelefone()]);
        } catch (PDOException $e) {
            error_log("Erro no ContatoDAO (create): " . $e->getMessage());
            return false;
        }
    }

    public function update(Contato $c) {
        try {
            $stmt = $this->db->prepare("UPDATE contatos SET nome = ?, email = ?, telefone = ? WHERE id = ?");
            return $stmt->execute([$c->getNome(), $c->getEmail(), $c->getTelefone(), $c->getId()]);
        } catch (PDOException $e) {
            error_log("Erro no ContatoDAO (update): " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM contatos WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Erro no ContatoDAO (delete): " . $e->getMessage());
            return false;
        }
    }
}