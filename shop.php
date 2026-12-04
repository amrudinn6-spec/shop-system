<?php
include 'includes/db.php';
$pageTitle = "Shop";
include 'includes/header.php';

// Get filters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;

// Load categories
$categories = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");

// Build query
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $sql .= " AND name LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}

if ($category_id > 0) {
    $sql .= " AND category_id = ?";
    $params[] = $category_id;
    $types .= "i";
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$products = $stmt->get_result();
?>

<div class="container my-5">

    <!-- PAGE HEADER -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">Shop Products</h1>
        <p class="text-muted">Browse our latest products for home, fashion, and lifestyle.</p>
    </div>

    <!-- FILTER BAR -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-5">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Search Products</label>
                <input type="text" name="search" class="form-control" placeholder="Search by product name..." value="<?php echo htmlspecialchars($search); ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Category</label>
                <select name="category" class="form-select">
                    <option value="0">All Categories</option>
                    <?php
                    $categories->data_seek(0);
                    while ($cat = $categories->fetch_assoc()):
                    ?>
                        <option value="<?php echo $cat['id']; ?>" <?php if ($category_id == $cat['id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($cat['category_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-dark">Apply</button>
            </div>
        </form>
    </div>

    <!-- PRODUCTS GRID -->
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

                            <?php if (!empty($row['description'])): ?>
                                <p class="text-muted small mb-2">
                                    <?php echo htmlspecialchars(mb_strimwidth($row['description'], 0, 70, "...")); ?>
                                </p>
                            <?php endif; ?>

                            <p class="fw-bold fs-5 mb-3"><?php echo number_format($row['price'], 2); ?> ETB</p>

                            <a href="/shop-system/product.php?id=<?php echo $row['id']; ?>" class="btn btn-dark mt-auto">View Product</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning rounded-4 shadow-sm text-center py-4">
                    No products found for your search or category.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>