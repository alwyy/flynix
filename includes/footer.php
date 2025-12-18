    </div><!-- End of .main-content -->

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-about">
                    <h3>FLYNIX</h3>
                    <p>FLYNIX adalah sepatu lari berperforma tinggi dengan desain ringan, grip kuat, dan bantalan responsif untuk mendukung kenyamanan serta kecepatan di berbagai medan.</p>
                    <div class="contact-info">
                        <p><i class="fas fa-phone"></i> 0812-3621-6362</p>
                        <p><i class="fas fa-envelope"></i> kontak@flyynixfootwear.id</p>
                        <p><i class="fas fa-map-marker-alt"></i> FLYNIX Headquarters, JKT</p>
                    </div>
                </div>
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="tentang.php">Tentang</a></li>
                        <li><a href="katalog.php">Katalog</a></li>
                        <li><a href="#">Sale</a></li>
                        <li><a href="#">Preview</a></li>
                        <li><a href="#">Karir</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>
                <div class="footer-newsletter">
                    <h4>Newsletter</h4>
                    <p>Get information and updates on FLYNIX by entering your email.</p>
                    <form class="footer-newsletter-form" method="POST">
                        <input type="email" name="email" placeholder="Enter your email" required>
                        <button type="submit" class="btn">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> FLYNIX Footwear. All rights reserved.</p>
                <div class="legal-links">
                    <a href="#">Terms</a>
                    <a href="#">Privacy</a>
                    <a href="#">Cookies</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if (isset($additional_scripts)): ?>
        <?php foreach ($additional_scripts as $script): ?>
            <script src="<?php echo htmlspecialchars($script); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['notification'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showNotification('<?php echo addslashes($_SESSION['notification']['message']); ?>', '<?php echo $_SESSION['notification']['type']; ?>');
            });
        </script>
        <?php unset($_SESSION['notification']); ?>
    <?php endif; ?>
</body>
</html>
