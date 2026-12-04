<?php
include 'includes/db.php';
$pageTitle = "Categories";
include 'includes/header.php';

$categories = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Shop Categories</h1>
        <p class="text-muted">Browse products by category.</p>
    </div>

    <div class="row g-4">
        <?php if ($categories->num_rows > 0): ?>
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="/shop-system/category.php?id=<?php echo $cat['id']; ?>" class="text-decoration-none text-dark">
                        <div class="card border-0 shadow-sm text-center p-5 card-hover h-100 rounded-4">
                            <div class="fs-1 mb-3">🗂️</div>
                            <h5 class="fw-semibold mb-0"><?php echo htmlspecialchars($cat['category_name']); ?></h5>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning rounded-4 shadow-sm">
                    No categories found.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>