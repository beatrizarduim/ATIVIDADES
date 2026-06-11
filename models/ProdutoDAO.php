<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Produto.php';

class ProdutoDAO {
    private $db;

    public function __construct() {
        $this->db = Database::getConexao();
    }

    public function readAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM produtos ORDER BY nome");
            $produtos = [];
            foreach ($stmt->fetchAll() as $row) {
                $produtos[] = new Produto($row['nome'], $row['descricao'], $row['preco'], $row['estoque'], $row['imagem'] ?? null, $row['id']);
            }
            return $produtos;
        } catch (PDOException $e) {
            error_log("Erro no ProdutoDAO (readAll): " . $e->getMessage());
            return [];
        }
    }

    public function readById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM produtos WHERE id = ?");
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            return $row ? new Produto($row['nome'], $row['descricao'], $row['preco'], $row['estoque'], $row['imagem'] ?? null, $row['id']) : null;
        } catch (PDOException $e) {
            error_log("Erro no ProdutoDAO (readById): " . $e->getMessage());
            return null;
        }
    }

    public function create(Produto $p) {
        try {
            $stmt = $this->db->prepare("INSERT INTO produtos (nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?)");
            return $stmt->execute([$p->getNome(), $p->getDescricao(), $p->getPreco(), $p->getEstoque(), $p->getImagem()]);
        } catch (PDOException $e) {
            error_log("Erro no ProdutoDAO (create): " . $e->getMessage());
            return false;
        }
    }

    public function update(Produto $p) {
        try {
            $stmt = $this->db->prepare("UPDATE produtos SET nome = ?, descricao = ?, preco = ?, estoque = ?, imagem = ? WHERE id = ?");
            return $stmt->execute([$p->getNome(), $p->getDescricao(), $p->getPreco(), $p->getEstoque(), $p->getImagem(), $p->getId()]);
        } catch (PDOException $e) {
            error_log("Erro no ProdutoDAO (update): " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmtImagem = $this->db->prepare("SELECT imagem FROM produtos WHERE id = ?");
            $stmtImagem->execute([$id]);
            $prod = $stmtImagem->fetch();
            if (!empty($prod['imagem']) && file_exists('uploads/' . $prod['imagem'])) {
                unlink('uploads/' . $prod['imagem']); 
            }

            $stmt = $this->db->prepare("DELETE FROM produtos WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Erro no ProdutoDAO (delete): " . $e->getMessage());
            return false;
        }
    }
}