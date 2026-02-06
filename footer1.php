<!-- footer.php -->
</div>
<footer class="text-light pt-5 pb-4" style="background-color: #0b1c2c;">
    <div class="container">
        <div class="row">
            <!-- Brand Info -->
            <div class="col-md-4 mb-4">
                <h4 class="fw-bold text-info">💻 LaptopStore</h4>
                <p class="small">
                    Explore premium laptops for gaming, work, and creativity — where performance meets innovation.
                </p>
                <p class="mb-1"><i class="bi bi-envelope text-info"></i> laptopstore3210@gmail.com</p>
                <p><i class="bi bi-telephone text-info"></i> +91 38765 43210</p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-2 mb-4">
                <h5 class="fw-bold text-info">Quick Links</h5>
                <ul class="list-unstyled small">
                    <li><a href="index.php" class="footer-link">Home</a></li>
                    <li><a href="shop.php" class="footer-link">Shop</a></li>
                    <li><a href="wishlist.php" class="footer-link">Wishlist</a></li>
                    <li><a href="cart.php" class="footer-link">Cart</a></li>
                </ul>
            </div>

            <!-- Company Info -->
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold text-info">Company</h5>
                <ul class="list-unstyled small">
                    <li><a href="about.php" class="footer-link">About Us</a></li>
                    <li><a href="contact.php" class="footer-link">Contact</a></li>
                    <li><a href="privacy_policy.php" class="footer-link">Privacy Policy</a></li>
                    <li><a href="terms.php" class="footer-link">Terms of Use</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold text-info">Stay Connected</h5>
                <form action="subscribe.php" method="POST" class="mb-3">
                    <div class="input-group input-group-sm">
                        <input type="email" name="email" class="form-control"
                            placeholder="Your email" required>
                        <button class="btn btn-info text-dark fw-bold" type="submit">Subscribe</button>
                    </div>
                </form>

            </div>
        </div>

        <hr class="border-secondary">
        <div class="text-center">
            <p class="mb-0 small text-muted">
                &copy; <?php echo date("Y"); ?> <span class="text-info">LaptopStore</span>. All rights reserved.
            </p>
        </div>
    </div>
</footer>

<!-- Footer Styles -->
<style>
    .footer-link {
        color: #cfd8dc;
        text-decoration: none;
        display: block;
        margin: 4px 0;
        transition: color 0.3s;
    }

    .footer-link:hover {
        color: #00bcd4;
        text-decoration: underline;
    }

    .social-link {
        color: #cfd8dc;
        font-size: 1.3rem;
        margin-right: 12px;
        transition: color 0.3s, transform 0.2s;
    }

    .social-link:hover {
        color: #00bcd4;
        transform: scale(1.15);
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>