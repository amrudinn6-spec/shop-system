<?php
include '../includes/auth.php';
include '../includes/db.php';

$productCount = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$categoryCount = $conn->query("SELECT COUNT(*) AS total FROM categories")->fetch_assoc()['total'];
$commentCount = $conn->query("SELECT COUNT(*) AS total FROM comments")->fetch_assoc()['total'];
$reactionCount = $conn->query("SELECT COUNT(*) AS total FROM reactions")->fetch_assoc()['total'];
$messageCount = $conn->query("SELECT COUNT(*) AS total FROM messages")->fetch_assoc()['total'];
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Admin Dashboard</h1>
            <p class="text-muted">Welcome, <?php echo $_SESSION['admin_username']; ?> 👋</p>
        </div>
        <a href="/shop-system/admin/logout.php" class="btn btn-danger">Logout</a>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4">
                <h5>Total Products</h5>
                <h2><?php echo $productCount; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4">
                <h5>Total Categories</h5>
                <h2><?php echo $categoryCount; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4">
                <h5>Total Comments</h5>
                <h2><?php echo $commentCount; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4">
                <h5>Total Reactions</h5>
                <h2><?php echo $reactionCount; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4">
                <h5>Total Messages</h5>
                <h2><?php echo $messageCount; ?></h2>
            </div>
        </div>
    </div>

    <h3 class="mb-3">Quick Management</h3>
    <div class="d-flex flex-wrap gap-3">
        <a href="/shop-system/admin/categories.php" class="btn btn-dark">Manage Categories</a>
        <a href="/shop-system/admin/products.php" class="btn btn-primary">Manage Products</a>
        <a href="/shop-system/admin/add_product.php" class="btn btn-success">Add Product</a>
        <a href="/shop-system/admin/comments.php" class="btn btn-warning">Comments</a>
        <a href="/shop-system/admin/messages.php" class="btn btn-info">Messages</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>