<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/functions.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = intval($_GET['id']);
$message = "";

// Fetch product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$productResult = $stmt->get_result();

if ($productResult->num_rows === 0) {
    die("Product not found.");
}

$product = $productResult->fetch_assoc();
$categories = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");

// Update product
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_id = intval($_POST['category_id']);
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = floatval($_POST['price']);
    $color = sanitize($_POST['color']);
    $size = sanitize($_POST['size']);
    $material = sanitize($_POST['material']);
    $dimensions = sanitize($_POST['dimensions']);
    $brand = sanitize($_POST['brand']);
    $tag = sanitize($_POST['tag']);

    $main_image = $product['main_image'];

    // Handle new image upload
    if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] == 0) {
        $image_name = time() . "_" . basename($_FILES['main_image']['name']);
        $target = "../uploads/products/" . $image_name;

        if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
            // Delete old image if exists
            if (!empty($product['main_image'])) {
                $oldImagePath = "../uploads/products/" . $product['main_image'];
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $main_image = $image_name;
        }
    }

    $stmt = $conn->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, color=?, size=?, material=?, dimensions=?, brand=?, tag=?, main_image=? WHERE id=?");
    $stmt->bind_param("issdsssssssi", $category_id, $name, $description, $price, $color, $size, $material, $dimensions, $brand, $tag, $main_image, $id);

    if ($stmt->execute()) {
        $message = "Product updated successfully.";

        // Refresh product data
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
    } else {
        $message = "Error updating product.";
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Product</h1>
        <a href="/shop-system/admin/products.php" class="btn btn-secondary">Back to Products</a>
    </div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 p-4">
        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo $cat['category_name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Price</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Color</label>
                    <input type="text" name="color" class="form-control" value="<?php echo htmlspecialchars($product['color']); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Size</label>
                    <input type="text" name="size" class="form-control" value="<?php echo htmlspecialchars($product['size']); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Material</label>
                    <input type="text" name="material" class="form-control" value="<?php echo htmlspecialchars($product['material']); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Dimensions</label>
                    <input type="text" name="dimensions" class="form-control" value="<?php echo htmlspecialchars($product['dimensions']); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Brand</label>
                    <input type="text" name="brand" class="form-control" value="<?php echo htmlspecialchars($product['brand']); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tag</label>
                    <input type="text" name="tag" class="form-control" value="<?php echo htmlspecialchars($product['tag']); ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Replace Main Image</label>
                    <input type="file" name="main_image" class="form-control" accept="image/*">
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="5"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>

                <?php if (!empty($product['main_image'])): ?>
                    <div class="col-12">
                        <label class="form-label d-block">Current Image</label>
                        <img src="/shop-system/uploads/products/<?php echo $product['main_image']; ?>" width="150" style="border-radius: 10px;">
                    </div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary mt-4">Update Product</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>