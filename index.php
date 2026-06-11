<?php
session_start();

require_once "models/ContatoDAO.php";
require_once "models/ClienteDAO.php";
require_once "models/ProdutoDAO.php";

$classe = $_GET['classe'] ?? 'contato';
$acao   = $_GET['acao']   ?? 'listar';

include "views/cabecalho.php";

if ($classe === 'contato') {
    $dao = new ContatoDAO();

    if ($acao === 'listar') {
        $listaContatos = $dao->readAll();
        include "views/contatos/lista.php";
    } 
    elseif ($acao === 'cadastrar') {
        include "views/contatos/form.php";
    } 
    elseif ($acao === 'salvar') {
        $nome     = trim($_POST['nome'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');

        if (empty($nome) || empty($email)) {
            $erro = "Por favor, preencha os campos obrigatórios: Nome e E-mail.";
            include "views/contatos/form.php";
        } else {
            $contato = new Contato($nome, $email, $telefone);
            if ($dao->create($contato)) {
                $_SESSION['flash_sucesso'] = "Contato cadastrado com sucesso!";
            }
            header("Location: index.php?classe=contato&acao=listar");
            exit;
        }
    } 
    elseif ($acao === 'editar') {
        $id = $_GET['id'] ?? null;
        $contato = $dao->readById($id);
        if ($contato) {
            include "views/contatos/editar.php";
        } else {
            header("Location: index.php?classe=contato&acao=listar");
            exit;
        }
    } 
    elseif ($acao === 'atualizar') {
        $id       = $_GET['id'] ?? null;
        $nome     = trim($_POST['nome'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');

        if (empty($nome) || empty($email)) {
            $erro = "Por favor, preencha os campos obrigatórios: Nome e E-mail.";
            $contato = new Contato($nome, $email, $telefone, $id);
            include "views/contatos/editar.php";
        } else {
            $contato = new Contato($nome, $email, $telefone, $id);
            if ($dao->update($contato)) {
                $_SESSION['flash_sucesso'] = "Contato atualizado com sucesso!";
            }
            header("Location: index.php?classe=contato&acao=listar");
            exit;
        }
    }
    elseif ($acao === 'excluir') {
        $id = $_GET['id'] ?? null;
        if ($id && $dao->delete($id)) {
            $_SESSION['flash_sucesso'] = "Contato excluído com sucesso!";
        }
        header("Location: index.php?classe=contato&acao=listar");
        exit;
    }
}

elseif ($classe === 'cliente') {
    $dao = new ClienteDAO();

    if ($acao === 'listar') {
        $listaClientes = $dao->readAll();
        include "views/clientes/lista.php";
    } 
    elseif ($acao === 'cadastrar') {
        include "views/clientes/form.php";
    } 
    elseif ($acao === 'salvar') {
        $nome     = trim($_POST['nome'] ?? '');
        $cpf      = trim($_POST['cpf'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');
        $endereco = trim($_POST['endereco'] ?? '');

        if (empty($nome) || empty($cpf) || empty($email)) {
            $erro = "Nome, CPF e E-mail são obrigatórios.";
            include "views/clientes/form.php";
        } else {
            $cliente = new Cliente($nome, $cpf, $email, $telefone, $endereco);
            if ($dao->create($cliente)) {
                $_SESSION['flash_sucesso'] = "Cliente cadastrado com sucesso!";
            }
            header("Location: index.php?classe=cliente&acao=listar");
            exit;
        }
    } 
    elseif ($acao === 'editar') {
        $id = $_GET['id'] ?? null;
        $cliente = $dao->readById($id);
        if ($cliente) {
            include "views/clientes/editar.php";
        } else {
            header("Location: index.php?classe=cliente&acao=listar");
            exit;
        }
    } 
    elseif ($acao === 'atualizar') {
        $id       = $_GET['id'] ?? null;
        $nome     = trim($_POST['nome'] ?? '');
        $cpf      = trim($_POST['cpf'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');
        $endereco = trim($_POST['endereco'] ?? '');

        if (empty($nome) || empty($cpf) || empty($email)) {
            $erro = "Nome, CPF e E-mail são obrigatórios.";
            $cliente = new Cliente($nome, $cpf, $email, $telefone, $endereco, $id);
            include "views/clientes/editar.php";
        } else {
            $cliente = new Cliente($nome, $cpf, $email, $telefone, $endereco, $id);
            if ($dao->update($cliente)) {
                $_SESSION['flash_sucesso'] = "Cliente atualizado com sucesso!";
            }
            header("Location: index.php?classe=cliente&acao=listar");
            exit;
        }
    }
    elseif ($acao === 'excluir') {
        $id = $_GET['id'] ?? null;
        if ($id && $dao->delete($id)) {
            $_SESSION['flash_sucesso'] = "Cliente excluído com sucesso!";
        }
        header("Location: index.php?classe=cliente&acao=listar");
        exit;
    }
}

elseif ($classe === 'produto') {
    $dao = new ProdutoDAO();

    if ($acao === 'listar') {
        $listaProdutos = $dao->readAll();
        include "views/produtos/lista.php";
    } 
    elseif ($acao === 'cadastrar') {
        include "views/produtos/form.php";
    } 
    elseif ($acao === 'salvar') {
        $nome      = trim($_POST['nome'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $preco     = floatval($_POST['preco'] ?? 0);
        $estoque   = intval($_POST['estoque'] ?? 0);
        $nomeArquivo = null;

        if (empty($nome) || $preco <= 0) {
            $erro = "Nome do produto e preço válido são obrigatórios.";
            include "views/produtos/form.php";
        } else {
            if (!empty($_FILES['imagem']['name'])) {
                $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
                if (in_array($extensao, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $nomeArquivo = uniqid('prod_', true) . '.' . $extensao;
                    if (!is_dir('uploads')) {
                        mkdir('uploads', 0777, true);
                    }
                    move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeArquivo);
                }
            }

            $produto = new Produto($nome, $descricao, $preco, $estoque, $nomeArquivo);
            if ($dao->create($produto)) {
                $_SESSION['flash_sucesso'] = "Produto cadastrado com sucesso!";
            }
            header("Location: index.php?classe=produto&acao=listar");
            exit;
        }
    } 
    elseif ($acao === 'editar') {
        $id = $_GET['id'] ?? null;
        $produto = $dao->readById($id);
        if ($produto) {
            include "views/produtos/editar.php";
        } else {
            header("Location: index.php?classe=produto&acao=listar");
            exit;
        }
    } 
    elseif ($acao === 'atualizar') {
        $id          = $_GET['id'] ?? null;
        $nome        = trim($_POST['nome'] ?? '');
        $descricao   = trim($_POST['descricao'] ?? '');
        $preco       = floatval($_POST['preco'] ?? 0);
        $estoque     = intval($_POST['estoque'] ?? 0);
        $nomeArquivo = $_POST['imagem_atual'] ?? null;

        if (empty($nome)) {
            $erro = "O nome do produto é obrigatório.";
            $produto = new Produto($nome, $descricao, $preco, $estoque, $nomeArquivo, $id);
            include "views/produtos/editar.php";
        } elseif ($preco <= 0) {
            $erro = "O preço deve ser maior que zero.";
            $produto = new Produto($nome, $descricao, $preco, $estoque, $nomeArquivo, $id);
            include "views/produtos/editar.php";
        } elseif ($estoque < 0) {
            $erro = "O estoque não pode ser negativo.";
            $produto = new Produto($nome, $descricao, $preco, $estoque, $nomeArquivo, $id);
            include "views/produtos/editar.php";
        } else {
            if (!empty($_FILES['imagem']['name'])) {
                $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
                if (in_array($extensao, ['jpg', 'jpeg', 'png', 'webp'])) {
                    if (!empty($nomeArquivo) && file_exists('uploads/' . $nomeArquivo)) {
                        unlink('uploads/' . $nomeArquivo);
                    }
                    $nomeArquivo = uniqid('prod_', true) . '.' . $extensao;
                    if (!is_dir('uploads')) {
                        mkdir('uploads', 0777, true);
                    }
                    move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeArquivo);
                }
            }

            $produto = new Produto($nome, $descricao, $preco, $estoque, $nomeArquivo, $id);
            if ($dao->update($produto)) {
                $_SESSION['flash_sucesso'] = "Produto updated com sucesso!";
            }
            header("Location: index.php?classe=produto&acao=listar");
            exit;
        }
    }
    elseif ($acao === 'excluir') {
        $id = $_GET['id'] ?? null;
        if ($id && $dao->delete($id)) {
            $_SESSION['flash_sucesso'] = "Produto excluído com sucesso!";
        }
        header("Location: index.php?classe=produto&acao=listar");
        exit;
    }
}

include "views/rodape.php";