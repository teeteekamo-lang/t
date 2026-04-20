</main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>index.php#about">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>index.php#contact">Contact</a></li>
                        <li><a href="<?php echo SITE_URL; ?>index.php#guidelines">Booking Policy</a></li>
                        <li><a href="<?php echo SITE_URL; ?>index.php#terms">Terms &amp; Conditions</a></li>
                        <?php if ($user->isLoggedIn()): ?>
                            <li><a href="<?php echo SITE_URL; ?>my-bookings.php">My Bookings</a></li>
                            <li><a href="<?php echo SITE_URL; ?>profile.php">My Profile</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p>Phone: <?php echo SITE_PHONE; ?></p>
                    <p>Email: <?php echo SITE_EMAIL; ?></p>
                    <p>Address: Brgy. Soledad, San Pablo City, Laguna</p>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="<?php echo SITE_URL; ?>js/script.js"></script>
</body>
</html>
