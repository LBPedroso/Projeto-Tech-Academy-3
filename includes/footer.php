

    <!-- Rodapé -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-info">
                    <h3><?php echo SITE_NAME; ?></h3>
                    <p>Consultoria estratégica para pequenos e médios negócios</p>
                </div>
                <div class="footer-links">
                    <a href="index.php">Início</a>
                    <a href="sobre.php">Sobre</a>
                    <a href="servicos.php">Serviços</a>
                    <a href="portfolio.php">Cases</a>
                    <a href="contato.php">Contato</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <?php if (isset($additional_js)): ?>
        <?php foreach ($additional_js as $js): ?>
            <script src="<?php echo $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
