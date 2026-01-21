<footer class="site-footer">
    <div class="container">
        <div class="footer-content">
            <span class="footer-logo">iepsicologias</span>
            <div class="footer-links">
                <a href="https://instagram.com/iepsicologias" target="_blank">Instagram</a>
                <a href="https://linkedin.com/company/iepsicologias" target="_blank">LinkedIn</a>
                <a href="mailto:contato@iepsicologias.com.br">Email</a>
            </div>
            <span class="footer-copy">&copy; <?php echo date('Y'); ?> ie psicologias. Todos os direitos reservados.</span>
        </div>
    </div>
</footer>

<script>
// Header scroll effect
window.addEventListener('scroll', function() {
    const header = document.getElementById('site-header');
    if (window.scrollY > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});
</script>

<?php wp_footer(); ?>
</body>
</html>
