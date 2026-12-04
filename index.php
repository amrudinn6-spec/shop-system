<?php
include 'includes/db.php';
$pageTitle = "Home";
include 'includes/header.php';

// Latest 8 products
$products = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 8");

// Categories
$categories = $conn->query("SELECT * FROM categories ORDER BY id DESC LIMIT 6");
?>

<div class="container my-5">

    <!-- HERO -->
    <section class="hero-gradient p-5 mb-5 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-light text-dark mb-3 px-3 py-2 rounded-pill">Welcome to OMEGA</span>
                <h1 class="display-5 fw-bold mb-3">Fashion, Home & Lifestyle in One Place</h1>
                <p class="lead text-light mb-4">
                    Shop quality clothes, rugs, carpets, mattresses, and household essentials with easy contact and trusted local service.
                </p>

                <a href="/shop-system/shop.php" class="btn btn-light btn-lg me-2 px-4">Shop Now</a>
                <a href="https://t.me/omega_shop" target="_blank" class="btn btn-success btn-lg px-4">
                    <i class="bi bi-telegram"></i> Contact
                </a>
            </div>

         <div class="col-lg-5 text-center">
    <div class="hero-slider rounded-4 shadow overflow-hidden position-relative">
        <img id="heroBanner"
             src="/shop-system/assets/images/banner1.jpg"
             class="img-fluid w-100"
             alt="OMEGA Banner">
    </div>
</div>
        </div>
    </section>

    <!-- CATEGORIES -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Shop by Category</h2>
            <a href="/shop-system/categories.php" class="btn btn-outline-dark btn-sm">View All</a>
        </div>

        <div class="row g-4">
            <?php if ($categories->num_rows > 0): ?>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="/shop-system/category.php?id=<?php echo $cat['id']; ?>" class="text-decoration-none text-dark">
                            <div class="card border-0 shadow-sm text-center p-4 card-hover h-100">
                                <div class="fs-1 mb-2">🗂️</div>
                                <h6 class="mb-0 fw-semibold"><?php echo htmlspecialchars($cat['category_name']); ?></h6>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No categories found.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- LATEST PRODUCTS -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Latest Products</h2>
            <a href="/shop-system/shop.php" class="btn btn-outline-dark btn-sm">View Shop</a>
        </div>

        <div class="row g-4">
            <?php if ($products->num_rows > 0): ?>
                <?php while ($row = $products->fetch_assoc()): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card border-0 shadow-sm h-100 card-hover rounded-4 overflow-hidden">
                            <?php if (!empty($row['main_image'])): ?>
                                <img src="/shop-system/uploads/products/<?php echo $row['main_image']; ?>" class="card-img-top" style="height: 250px; object-fit: cover;" alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x300?text=No+Image" class="card-img-top" style="height: 250px; object-fit: cover;" alt="No Image">
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>

                                <?php if (!empty($row['tag'])): ?>
                                    <span class="badge bg-dark mb-2"><?php echo htmlspecialchars($row['tag']); ?></span>
                                <?php endif; ?>

                                <p class="fw-bold fs-5 mb-3"><?php echo number_format($row['price'], 2); ?> ETB</p>

                                <a href="/shop-system/product.php?id=<?php echo $row['id']; ?>" class="btn btn-dark mt-auto">View Product</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No products found.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="mb-5">
        <h2 class="section-title text-center mb-4">Why Shop With Us?</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center p-4 h-100 card-hover">
                    <div class="fs-1 mb-3">✅</div>
                    <h5>Quality Products</h5>
                    <p class="text-muted mb-0">Carefully selected products for your home and lifestyle.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center p-4 h-100 card-hover">
                    <div class="fs-1 mb-3">💰</div>
                    <h5>Affordable Prices</h5>
                    <p class="text-muted mb-0">Good value without unnecessary complexity or markup.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center p-4 h-100 card-hover">
                    <div class="fs-1 mb-3">📩</div>
                    <h5>Easy Contact</h5>
                    <p class="text-muted mb-0">Customers can quickly ask questions on Telegram.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center p-4 h-100 card-hover">
                    <div class="fs-1 mb-3">🏪</div>
                    <h5>Trusted Seller</h5>
                    <p class="text-muted mb-0">Built for real local business, not just for show.</p>
                </div>
            </div>
        </div>
    </section>

</div>

<?php include 'includes/footer.php'; ?>