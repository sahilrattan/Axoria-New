    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3>Axoria</h3>
                <p>Premium quality accessories crafted for elegance and modern lifestyle.</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <a href="home.php">Home</a>
                <a href="login.php">Login</a>
                <a href="cart.php">Cart</a>
            </div>
            <div class="footer-section">
                <h4>Customer Support</h4>
                <a href="contact.php">Contact Us</a>
                <a href="#">Returns</a>
                <a href="#">Privacy Policy</a>
            </div>
            <div class="footer-section">
                <h4>Follow Us</h4>
                <div class="social-icons">
                    
            
                    <a href="https://www.instagram.com/axoria_fashionhub/" target="_blank">
                     <i class="fab fa-instagram"></i>
                        </a>
    
                </div>
                <h4 style="margin-top: 25px; margin-bottom: 15px;">Secure Payments</h4>
                <div class="payment-icons">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-paypal"></i>
                    <i class="fab fa-cc-amex"></i>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 Axoria. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Font Awesome and Common Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>
    <script src="script.js"></script>
    
    <script>
        // Search Functionality
        function searchProducts() {
            const input = document.getElementById('productSearch').value.toLowerCase();
            const cards = document.querySelectorAll('.product-card');
            cards.forEach(card => {
                const name = card.querySelector('h3').innerText.toLowerCase();
                card.style.display = name.includes(input) ? "block" : "none";
            });
        }

        // Reveal Animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    </script>
</body>
</html>
