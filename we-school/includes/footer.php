    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-brand">
                        <i class="fas fa-mug-hot"></i>
                        Black Coffee
                    </div>
                    <p class="footer-text">
                        Premium coffee for premium moments. We've been serving the finest 
                        coffee since 2010, bringing you the perfect cup every time.
                    </p>
                    <div class="footer-social">
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div>
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="index.php"><i class="fas fa-chevron-right me-2"></i>Home</a></li>
                        <li><a href="products.php"><i class="fas fa-chevron-right me-2"></i>Menu</a></li>
                        <li><a href="favorites.php"><i class="fas fa-chevron-right me-2"></i>Favorites</a></li>
                        <li><a href="cart.php"><i class="fas fa-chevron-right me-2"></i>Cart</a></li>
                    </ul>
                </div>
                
                <div>
                    <h5 class="footer-title">Company</h5>
                    <ul class="footer-links">
                        <li><a href="about.php"><i class="fas fa-chevron-right me-2"></i>About Us</a></li>
                        <li><a href="contact.php"><i class="fas fa-chevron-right me-2"></i>Contact</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Careers</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2"></i>Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div>
                    <h5 class="footer-title">Contact</h5>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-map-marker-alt me-2"></i>Dubai, UAE</a></li>
                        <li><a href="#"><i class="fas fa-phone me-2"></i>+971 50 123 4567</a></li>
                        <li><a href="#"><i class="fas fa-envelope me-2"></i>hello@blackcoffee.com</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2026 Black Coffee. All rights reserved. Made with <i class="fas fa-heart text-danger mx-1"></i> and <i class="fas fa-coffee mx-1"></i></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function addToCart(id, name, price) {
            fetch('cart-handler.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=add&id=${id}&name=${encodeURIComponent(name)}&price=${price}&qty=1`
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    alert(name + ' added to cart!');
                    location.reload();
                }
            });
        }

        function toggleFav(id, btn) {
            fetch('cart-handler.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=fav&id=${id}`
            })
            .then(r => r.json())
            .then(data => {
                if (data.fav) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        }
    </script>
</body>
</html>