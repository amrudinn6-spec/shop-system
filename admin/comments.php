<?php
include '../includes/auth.php';
include '../includes/db.php';

// Approve comment
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $conn->query("UPDATE comments SET status='approved' WHERE id=$id");
    header("Location: comments.php");
    exit();
}

// Delete comment
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM comments WHERE id=$id");
    header("Location: comments.php");
    exit();
}

// Get all comments
$comments = $conn->query("SELECT * FROM comments ORDER BY id DESC");
?>

<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4">Manage Comments</h1>

    <div class="card p-4 shadow-sm">
        <?php if ($comments->num_rows > 0): ?>
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Product ID</th>
                        <th>Nickname</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $comments->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['product_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['nickname']); ?></td>
                            <td><?php echo htmlspecialchars($row['comment']); ?></td>
                            <td>
                                <?php if ($row['status'] == 'approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['status'] != 'approved'): ?>
                                    <a href="?approve=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Approve</a>
                                <?php endif; ?>
                                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete comment?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No comments yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>