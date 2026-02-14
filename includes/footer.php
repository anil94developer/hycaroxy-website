    </main>
    <footer class="site-footer">
        <div class="footer-main">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-col">
                        <h3><?php echo SITE_NAME; ?></h3>
                        <p class="footer-tagline"><?php echo SITE_TAGLINE; ?></p>
                        <p class="footer-hindi">बिहार बोर्ड मैट्रिक तथा इंटर जनरल कंप्टीशन की तैयारी</p>
                    </div>
                    <div class="footer-col">
                        <h4>Quick Links</h4>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="about.php">About</a></li>
                            <li><a href="courses.php">Courses</a></li>
                            <li><a href="news.php">News & Updates</a></li>
                            <li><a href="contact.php">Contact</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h4>Contact Us</h4>
                        <p>📍 <?php echo SITE_ADDRESS; ?></p>
                        <p>📞 <a href="tel:<?php echo SITE_PHONE; ?>"><?php echo SITE_PHONE; ?></a></p>
                        <p>✉️ <a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="<?php echo BASE_URL; ?>js/main.js"></script>
</body>
</html>
