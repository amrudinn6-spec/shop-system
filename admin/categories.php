<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/functions.php';

$message = "";

// Add category
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_category'])) {
    $category_name = sanitize($_POST['category_name']);

    if (!empty($category_name)) {
        $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->bind_param("s", $category_name);

        if ($stmt->execute()) {
            $message = "Category added successfully.";
        } else {
            $message = "Error adding category.";
        }
    }
}

// Delete category
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Check if category is used by any product
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM products WHERE category_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_assoc()['total'];

    if ($count > 0) {
        $message = "Cannot delete category. It is being used by existing products.";
    } else {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: categories.php");
        exit();
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manage Categories</h1>
        <a href="/shop-system/admin/dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 p-4 mb-4">
        <h4 class="mb-3">Add New Category</h4>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" name="category_name" class="form-control" placeholder="Enter category name" required>
            </div>
            <button type="submit" name="add_category" class="btn btn-dark">Add Category</button>
        </form>
    </div>

    <div class="card shadow-sm border-0 p-4">
        <h4 class="mb-3">All Categories</h4>

        <?php if ($categories->num_rows > 0): ?>
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $categories->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['category_name']; ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                            <td>
                                <a href="categories.php?delete=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this category?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No categories found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>