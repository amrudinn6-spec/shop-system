<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/functions.php';

$message = "";
$categories = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");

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

    $main_image = "";

    // MAIN IMAGE UPLOAD
    if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] == 0) {
        $image_name = time() . "_" . basename($_FILES['main_image']['name']);
        $target = "../uploads/products/" . $image_name;

        if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
            $main_image = $image_name;
        }
    }

    // INSERT PRODUCT
    $stmt = $conn->prepare("INSERT INTO products (category_id, name, description, price, color, size, material, dimensions, brand, tag, main_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdsssssss", $category_id, $name, $description, $price, $color, $size, $material, $dimensions, $brand, $tag, $main_image);

    if ($stmt->execute()) {
        $product_id = $conn->insert_id;

        // EXTRA IMAGES UPLOAD 🔥
        if (!empty($_FILES['extra_images']['name'][0])) {
            foreach ($_FILES['extra_images']['name'] as $key => $imageName) {

                $tmpName = $_FILES['extra_images']['tmp_name'][$key];
                $error = $_FILES['extra_images']['error'][$key];

                if ($error === 0 && !empty($imageName)) {

                    $ext = pathinfo($imageName, PATHINFO_EXTENSION);
                    $newImageName = time() . "_" . rand(1000,9999) . "." . $ext;
                    $targetPath = "../uploads/products/" . $newImageName;

                    if (move_uploaded_file($tmpName, $targetPath)) {

                        $imgStmt = $conn->prepare("INSERT INTO product_images (product_id, image_name) VALUES (?, ?)");
                        $imgStmt->bind_param("is", $product_id, $newImageName);
                        $imgStmt->execute();
                    }
                }
            }
        }

        $message = "Product added successfully.";
    } else {
        $message = "Error adding product.";
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Add Product</h1>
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
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['category_name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Price</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Color</label>
                    <input type="text" name="color" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Size</label>
                    <input type="text" name="size" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Material</label>
                    <input type="text" name="material" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Dimensions</label>
                    <input type="text" name="dimensions" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Brand</label>
                    <input type="text" name="brand" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tag</label>
                    <input type="text" name="tag" class="form-control" placeholder="New / Featured / Popular">
                </div>

                <!-- MAIN IMAGE -->
                <div class="col-md-6">
                    <label class="form-label">Main Image</label>
                    <input type="file" name="main_image" class="form-control" accept="image/*">
                </div>

                <!-- EXTRA IMAGES 🔥 -->
                <div class="col-md-6">
                    <label class="form-label">Extra Product Images</label>
                    <input type="file" name="extra_images[]" class="form-control" multiple accept="image/*">
                    <small class="text-muted">You can select multiple images for this product.</small>
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="5"></textarea>
                </div>

            </div>

            <button type="submit" class="btn btn-success mt-4">Save Product</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>