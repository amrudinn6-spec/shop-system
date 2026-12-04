<footer class="bg-dark text-white mt-5 pt-5 pb-4">
    <div class="container">
        <div class="row g-4">

            <!-- BRAND -->
            <div class="col-md-4">
                <h5 class="fw-bold">🛍️ OMEGA</h5>
                <p class="text-light mb-0">
                    A trusted local store for fashion, home essentials, rugs, carpets, mattresses, and more.
                </p>
            </div>

            <!-- LINKS -->
            <div class="col-md-4">
                <h6 class="fw-bold">Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="/shop-system/" class="text-decoration-none text-light">Home</a></li>
                    <li><a href="/shop-system/shop.php" class="text-decoration-none text-light">Shop</a></li>
                    <li><a href="/shop-system/categories.php" class="text-decoration-none text-light">Categories</a></li>
                    <li><a href="/shop-system/admin/" class="text-decoration-none text-light">Admin</a></li>
                </ul>
            </div>

            <!-- CONTACT -->
            <div class="col-md-4">
                <h6 class="fw-bold">Contact</h6>
                <p class="mb-2">Telegram for orders and questions</p>
                <a href="https://t.me/omega_shop" target="_blank" class="btn btn-success">
                    <i class="bi bi-telegram"></i> Message Us
                </a>
            </div>

        </div>

        <hr class="border-secondary my-4">

        <div class="text-center small text-light">
            &copy; <?php echo date("Y"); ?> OMEGA. All rights reserved.
        </div>
    </div>
</footer>

<!-- JS (IMPORTANT: keep this at bottom) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- HERO IMAGE SLIDER -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const heroBanner = document.getElementById("heroBanner");

    if (heroBanner) {
        const images = [
            "/shop-system/assets/images/banner1.jpg",
            "/shop-system/assets/images/banner2.jpg",
            "/shop-system/assets/images/banner3.jpg",
            "/shop-system/assets/images/banner4.jpg",
            "/shop-system/assets/images/banner5.jpg"
        ];

        let current = 0;

        setInterval(() => {
            heroBanner.style.transform = "translateX(100%)";
            heroBanner.style.opacity = "0";

            setTimeout(() => {
                current = (current + 1) % images.length;
                heroBanner.src = images[current];
                heroBanner.style.transition = "none";
                heroBanner.style.transform = "translateX(-100%)";

                setTimeout(() => {
                    heroBanner.style.transition = "all 0.8s ease";
                    heroBanner.style.transform = "translateX(0)";
                    heroBanner.style.opacity = "1";
                }, 50);
            }, 400);

        }, 5000); // slower: every 5 sec
    }
});
</script>

<!-- DARK MODE -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("themeToggle");

    function updateThemeIcon() {
        if (!toggle) return;
        toggle.textContent = document.body.classList.contains("dark-mode") ? "☀️" : "🌙";
    }

    if (localStorage.getItem("omegaTheme") === "dark") {
        document.body.classList.add("dark-mode");
    }

    updateThemeIcon();

    if (toggle) {
        toggle.addEventListener("click", function () {
            document.body.classList.toggle("dark-mode");

            if (document.body.classList.contains("dark-mode")) {
                localStorage.setItem("omegaTheme", "dark");
            } else {
                localStorage.setItem("omegaTheme", "light");
            }

            updateThemeIcon();
        });
    }
});
</script>

</body>
</html>