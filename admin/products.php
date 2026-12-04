<?php
include '../includes/auth.php';
include '../includes/db.php';

// Delete product
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Get product image first
    $stmt = $conn->prepare("SELECT main_image FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();

        // Delete image file if exists
        if (!empty($product['main_image'])) {
            $imagePath = "../uploads/products/" . $product['main_image'];

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    }

    // Delete product from database
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: products.php");
    exit();
}

$sql = "SELECT products.*, categories.category_name 
        FROM products 
        LEFT JOIN categories ON products.category_id = categories.id
        ORDER BY products.id DESC";

$products = $conn->query($sql);
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manage Products</h1>
        <div>
            <a href="/shop-system/admin/add_product.php" class="btn btn-success">Add Product</a>
            <a href="/shop-system/admin/dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>

    <div class="card shadow-sm border-0 p-4">
        <?php if ($products->num_rows > 0): ?>
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Tag</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $products->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <?php if (!empty($row['main_image'])): ?>
                                    <img src="/shop-system/uploads/products/<?php echo $row['main_image']; ?>" width="70" height="70" style="object-fit: cover; border-radius: 8px;">
                                <?php else: ?>
                                    No Image
                                <?php endif; ?>
                            </td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['category_name'] ?? 'No Category'; ?></td>
                            <td><?php echo $row['price']; ?> ETB</td>
                            <td><?php echo $row['tag']; ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                            <td>
                                <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                                <a href="products.php?delete=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this product?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>