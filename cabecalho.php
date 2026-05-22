<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Contatos</title>
</head>
<body id="corpo-pagina" style="font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f7f6; transition: background-color 0.3s, color 0.3s;">

    <div style="background-color:rgb(243, 12, 147); color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; border-radius: 5px; margin-bottom: 10px;">
        <h1 style="margin: 0;">Agenda de Contatos</h1>
        <button id="btn-modo-escuro" style="background-color: white; color:rgb(255, 0, 179); border: none; padding: 10px 15px; font-weight: bold; border-radius: 4px; cursor: pointer;">
            Modo Escuro
        </button>
    </div>

    <nav style="background-color: #343a40; padding: 12px; margin-bottom: 25px; border-radius: 5px; display: flex; gap: 20px;">
        <a href="index.php" style="color: white; text-decoration: none; font-weight: bold;">Contatos</a>
        <a href="clientes.php" style="color: white; text-decoration: none; font-weight: bold;">Clientes</a>
        <a href="produtos.php" style="color: white; text-decoration: none; font-weight: bold;">Produtos</a>
    </nav>

    <div style="background-color: white; padding: 20px; border-radius: 5px; box-shadow: 0px 2px 5px rgba(0,0,0,0.05); transition: background-color 0.3s;">

    <script>
        const btnModoEscuro = document.getElementById('btn-modo-escuro');
        const corpoPagina = document.getElementById('corpo-pagina');
        const containerPrincipal = document.querySelector('div[style*="background-color: white"]');

        // Verifica se o usuário já tinha ativado o modo escuro antes
        if (localStorage.getItem('modoEscuro') === 'ativado') {
            ativarModoEscuro();
        }

        btnModoEscuro.addEventListener('click', () => {
            if (corpoPagina.style.backgroundColor === 'rgb(52, 58, 64)' || localStorage.getItem('modoEscuro') === 'ativado') {
                desativarModoEscuro();
            } else {
                ativarModoEscuro();
            }
        });

        function activarModoEscuro() {
            corpoPagina.style.backgroundColor = '#343a40';
            corpoPagina.style.color = '#ffffff';
            if (containerPrincipal) {
                containerPrincipal.style.backgroundColor = '#212529';
            }
            btnModoEscuro.textContent = 'Modo Claro';
            btnModoEscuro.style.backgroundColor = '#343a40';
            btnModoEscuro.style.color = '#ffffff';
            localStorage.setItem('modoEscuro', 'ativado');
        }

        function desativarModoEscuro() {
            corpoPagina.style.backgroundColor = '#f4f7f6';
            corpoPagina.style.color = '#000000';
            if (containerPrincipal) {
                containerPrincipal.style.backgroundColor = '#ffffff';
            }
            btnModoEscuro.textContent = 'Modo Escuro';
            btnModoEscuro.style.backgroundColor = '#ffffff';
            btnModoEscuro.style.color = '#007bff';
            localStorage.setItem('modoEscuro', 'desativado');
        }
    </script>