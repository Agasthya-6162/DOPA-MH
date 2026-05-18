    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>About DOPA-MH</h3>
                    <p>Doctor of Pharmacy Association Maharashtra is dedicated to advancing Pharm.D recognition, clinical excellence, and pharmaceutical education across India since 2015.</p>
                    <div class="footer-social">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="membership.php">Membership</a></li>
                        <li><a href="events.php">Events</a></li>
                        <li><a href="board.php">Leadership</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Our Work</h3>
                    <ul>
                        <li><a href="about.php">Policy Advocacy</a></li>
                        <li><a href="about.php">Clinical Recognition</a></li>
                        <li><a href="about.php">Academic Support</a></li>
                        <li><a href="about.php">Student Welfare</a></li>
                        <li><a href="contact.php">Grievance Support</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Contact Info</h3>
                    <ul class="contact-info">
                        <li><i class="fas fa-envelope"></i><span>dopamh@gmail.com</span></li>
                        <li><i class="fas fa-phone"></i><span>7276363685 / 8087151672</span></li>
                        <li><i class="fas fa-map-marker-alt"></i><span>Mumbai, Maharashtra, India</span></li>
                    </ul>
                    <div style="margin-top:1.5rem;">
                        <h4 style="color:rgba(255,255,255,0.65); font-size:0.8rem; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:0.6rem; font-weight:600;">Newsletter</h4>
                        <form action="subscribe.php" method="POST" class="newsletter-form">
                            <input type="email" name="email" placeholder="Your email address" required>
                            <button type="submit"><i class="fas fa-paper-plane"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Doctor of Pharmacy Association Maharashtra. All rights reserved.</p>
                <div class="footer-links">
                    <a href="privacy.php">Privacy Policy</a>
                    <a href="terms.php">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <?php
    // Determine JS path based on file depth
    $js_path = (basename(dirname(__FILE__)) === 'admin') ? '../assets/js/main.js' : 'assets/js/main.js';
    ?>
    <script src="<?php echo $js_path; ?>"></script>
</body>
</html>
