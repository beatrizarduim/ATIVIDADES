<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Contatos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; transition: background-color 0.3s, color 0.3s; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #eee; color: #333; }
        body.dark-mode { background-color: #343a40; color: #ffffff; }
        body.dark-mode th { background-color: #212529; border-color: #555; color: #fff; }
        body.dark-mode td { border-color: #555; background-color: #2c3034; color: #fff; }
    </style>
</head>
<body id="corpo-pagina">

    <div style="background-color:rgb(243, 12, 147); color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; border-radius: 5px; margin-bottom: 10px;">
        <h1 style="margin: 0;">Agenda Multicamadas</h1>
        <button id="btn-modo-escuro" style="background-color: white; color:rgb(255, 0, 179); border: none; padding: 10px 15px; font-weight: bold; border-radius: 4px; cursor: pointer;">
            Modo Escuro
        </button>
    </div>

    <nav style="background-color: #343a40; padding: 12px; margin-bottom: 25px; border-radius: 5px; display: flex; gap: 20px;">
        <a href="index.php?classe=contato&acao=listar" style="color: white; text-decoration: none; font-weight: bold;">Contatos</a>
        <a href="index.php?classe=cliente&acao=listar" style="color: white; text-decoration: none; font-weight: bold;">Clientes</a>
        <a href="index.php?classe=produto&acao=listar" style="color: white; text-decoration: none; font-weight: bold;">Produtos</a>
    </nav>

    <?php if (!empty($_SESSION['flash_sucesso'])): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb; font-weight: bold;">
            <?= $_SESSION['flash_sucesso']; unset($_SESSION['flash_sucesso']); ?>
        </div>
    <?php endif; ?>