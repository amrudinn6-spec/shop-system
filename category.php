<?php
include 'includes/db.php';
$pageTitle = "Category";
include 'includes/header.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Category not found.");
}

$category_id = intval($_GET['id']);

// Get category info
$catStmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$catStmt->bind_param("i", $category_id);
$catStmt->execute();
$catResult = $catStmt->get_result();

if ($catResult->num_rows === 0) {
    die("Category not found.");
}

$category = $catResult->fetch_assoc();

// Get products in this category
$productStmt = $conn->prepare("SELECT * FROM products WHERE category_id = ? ORDER BY id DESC");
$productStmt->bind_param("i", $category_id);
$productStmt->execute();
$products = $productStmt->get_result();
?>

<div class="container my-5">
    <div class="mb-4">
        <a href="/shop-system/categories.php" class="btn btn-outline-dark btn-sm mb-3">← Back to Categories</a>
        <h1 class="fw-bold"><?php echo htmlspecialchars($category['category_name']); ?></h1>
        <p class="text-muted">Browse all products in this category.</p>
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
            <div class="col-12">
                <div class="alert alert-warning rounded-4 shadow-sm">
                    No products found in this category yet.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>