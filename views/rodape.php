<hr style="margin-top: 50px; border: 0; border-top: 1px solid #ccc;">
    <footer style="text-align: center; color: #666; font-size: 0.9em; padding: 10px 0;">
        &copy; <?= date('Y') ?> - Agenda Multicamadas - Desenvolvido no Curso SENAI
    </footer>

    <script>
        const btnModoEscuro = document.getElementById('btn-modo-escuro');
        const corpoPagina = document.getElementById('corpo-pagina');

        if (localStorage.getItem('modoEscuro') === 'ativo') {
            corpoPagina.classList.add('dark-mode');
            btnModoEscuro.textContent = 'Modo Claro';
        }

        btnModoEscuro.addEventListener('click', () => {
            corpoPagina.classList.toggle('dark-mode');
            
            if (corpoPagina.classList.contains('dark-mode')) {
                localStorage.setItem('modoEscuro', 'ativo');
                btnModoEscuro.textContent = 'Modo Claro';
            } else {
                localStorage.setItem('modoEscuro', 'inativo');
                btnModoEscuro.textContent = 'Modo Escuro';
            }
        });
    </script>
</body>
</html>