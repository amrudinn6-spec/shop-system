<?php
include 'includes/db.php';
include 'includes/functions.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Product not found.");
}

$id = intval($_GET['id']);
$user_ip = $_SERVER['REMOTE_ADDR'];
$savedNickname = isset($_COOKIE['customer_nickname']) ? $_COOKIE['customer_nickname'] : "";

// =========================
// AJAX REACTION
// =========================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['react'])) {
    $reactionType = sanitize($_POST['reaction_type']);

    if (in_array($reactionType, ['love', 'like', 'want'])) {
        $checkStmt = $conn->prepare("SELECT id FROM reactions WHERE product_id = ? AND reaction_type = ? AND user_ip = ?");
        $checkStmt->bind_param("iss", $id, $reactionType, $user_ip);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows == 0) {
            $stmt = $conn->prepare("INSERT INTO reactions (product_id, reaction_type, user_ip) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $id, $reactionType, $user_ip);
            $stmt->execute();

            $loveCount = $conn->query("SELECT COUNT(*) AS total FROM reactions WHERE product_id = $id AND reaction_type = 'love'")->fetch_assoc()['total'];
            $likeCount = $conn->query("SELECT COUNT(*) AS total FROM reactions WHERE product_id = $id AND reaction_type = 'like'")->fetch_assoc()['total'];
            $wantCount = $conn->query("SELECT COUNT(*) AS total FROM reactions WHERE product_id = $id AND reaction_type = 'want'")->fetch_assoc()['total'];

            echo json_encode([
                "status" => "success",
                "message" => "Reaction added!",
                "love" => $loveCount,
                "like" => $likeCount,
                "want" => $wantCount
            ]);
        } else {
            $loveCount = $conn->query("SELECT COUNT(*) AS total FROM reactions WHERE product_id = $id AND reaction_type = 'love'")->fetch_assoc()['total'];
            $likeCount = $conn->query("SELECT COUNT(*) AS total FROM reactions WHERE product_id = $id AND reaction_type = 'like'")->fetch_assoc()['total'];
            $wantCount = $conn->query("SELECT COUNT(*) AS total FROM reactions WHERE product_id = $id AND reaction_type = 'want'")->fetch_assoc()['total'];

            echo json_encode([
                "status" => "warning",
                "message" => "You already reacted with this.",
                "love" => $loveCount,
                "like" => $likeCount,
                "want" => $wantCount
            ]);
        }
    } else {
        echo json_encode([
            "status" => "danger",
            "message" => "Invalid reaction."
        ]);
    }
    exit();
}

// =========================
// AJAX COMMENT
// =========================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_comment'])) {
    $nickname = sanitize($_POST['nickname']);
    $comment = sanitize($_POST['comment']);

    if (!empty($nickname) && !empty($comment)) {
        // Prevent duplicate spam within last 5 minutes
        $spamCheck = $conn->prepare("SELECT id FROM comments WHERE product_id = ? AND nickname = ? AND comment = ? AND user_ip = ? AND created_at >= NOW() - INTERVAL 5 MINUTE");
        $spamCheck->bind_param("isss", $id, $nickname, $comment, $user_ip);
        $spamCheck->execute();
        $spamResult = $spamCheck->get_result();

        if ($spamResult->num_rows == 0) {
            $stmt = $conn->prepare("INSERT INTO comments (product_id, nickname, comment, status, user_ip) VALUES (?, ?, ?, 'approved', ?)");
            $stmt->bind_param("isss", $id, $nickname, $comment, $user_ip);

            if ($stmt->execute()) {
                setcookie("customer_nickname", $nickname, time() + (86400 * 30), "/");

                $createdAt = date("Y-m-d H:i:s");

                echo json_encode([
                    "status" => "success",
                    "message" => "Comment added successfully!",
                    "nickname" => htmlspecialchars($nickname),
                    "comment" => nl2br(htmlspecialchars($comment)),
                    "created_at" => $createdAt
                ]);
            } else {
                echo json_encode([
                    "status" => "danger",
                    "message" => "Failed to add comment."
                ]);
            }
        } else {
            echo json_encode([
                "status" => "warning",
                "message" => "Duplicate comment blocked. Try something new 😅"
            ]);
        }
    } else {
        echo json_encode([
            "status" => "danger",
            "message" => "Please fill in all comment fields."
        ]);
    }
    exit();
}

// =========================
// PRODUCT QUERY
// =========================
$sql = "SELECT products.*, categories.category_name 
        FROM products
        LEFT JOIN categories ON products.category_id = categories.id
        WHERE products.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();

// Reaction counts
$loveCount = $conn->query("SELECT COUNT(*) AS total FROM reactions WHERE product_id = $id AND reaction_type = 'love'")->fetch_assoc()['total'];
$likeCount = $conn->query("SELECT COUNT(*) AS total FROM reactions WHERE product_id = $id AND reaction_type = 'like'")->fetch_assoc()['total'];
$wantCount = $conn->query("SELECT COUNT(*) AS total FROM reactions WHERE product_id = $id AND reaction_type = 'want'")->fetch_assoc()['total'];

// Approved comments
$commentsStmt = $conn->prepare("SELECT * FROM comments WHERE product_id = ? AND status = 'approved' ORDER BY id DESC");
$commentsStmt->bind_param("i", $id);
$commentsStmt->execute();
$comments = $commentsStmt->get_result();
?>

<?php include 'includes/header.php'; ?>

<style>
.reaction-btn {
    transition: transform 0.15s ease, box-shadow 0.15s ease;
    position: relative;
    overflow: hidden;
}

.reaction-btn:hover {
    transform: translateY(-2px) scale(1.03);
}

.reaction-btn:active {
    transform: scale(0.92);
}

.spark {
    animation: popSpark 0.6s ease;
}

@keyframes popSpark {
    0% { transform: scale(1); }
    30% { transform: scale(1.15); }
    60% { transform: scale(0.95); }
    100% { transform: scale(1); }
}

.fade-alert {
    transition: opacity 0.5s ease;
}
</style>

<div class="container my-5">
    <div class="row g-5">
        <div class="col-md-6">
            <?php if (!empty($product['main_image'])): ?>
                <img src="/shop-system/uploads/products/<?php echo $product['main_image']; ?>"
                
                class="img-fluid rounded shadow-sm" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <?php
$imgStmt = $conn->prepare("SELECT * FROM product_images WHERE product_id = ?");
$imgStmt->bind_param("i", $id);
$imgStmt->execute();
$extraImages = $imgStmt->get_result();
?>

<?php if ($extraImages->num_rows > 0): ?>
    <div class="d-flex gap-2 mt-3 flex-wrap">
        <?php while ($img = $extraImages->fetch_assoc()): ?>
            <img src="/shop-system/uploads/products/<?php echo $img['image_name']; ?>"
                 width="80"
                 height="80"
                 style="object-fit: cover; border-radius: 8px; cursor: pointer;"
                 onclick="this.closest('.col-md-6').querySelector('img').src=this.src">
        <?php endwhile; ?>
    </div>
<?php endif; ?>
            <?php else: ?>
                <img src="https://via.placeholder.com/600x500?text=No+Image" class="img-fluid rounded shadow-sm" alt="No Image">
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="text-muted"><?php echo $product['category_name'] ?? 'No Category'; ?></p>
            <h3 class="fw-bold mb-3"><?php echo number_format($product['price'], 2); ?> ETB</h3>

            <?php if (!empty($product['tag'])): ?>
                <span class="badge bg-dark mb-3"><?php echo htmlspecialchars($product['tag']); ?></span>
            <?php endif; ?>

            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

            <div id="reaction-message"></div>

            <div class="mb-4">
                <div class="d-flex flex-wrap gap-2">
                    <form class="reaction-form">
                        <input type="hidden" name="reaction_type" value="love">
                        <input type="hidden" name="react" value="1">
                        <button type="submit" class="btn btn-outline-danger reaction-btn" data-type="love">❤️ Love (<span id="love-count"><?php echo $loveCount; ?></span>)</button>
                    </form>

                    <form class="reaction-form">
                        <input type="hidden" name="reaction_type" value="like">
                        <input type="hidden" name="react" value="1">
                        <button type="submit" class="btn btn-outline-primary reaction-btn" data-type="like">👍 Like (<span id="like-count"><?php echo $likeCount; ?></span>)</button>
                    </form>

                    <form class="reaction-form">
                        <input type="hidden" name="reaction_type" value="want">
                        <input type="hidden" name="react" value="1">
                        <button type="submit" class="btn btn-outline-warning reaction-btn" data-type="want">🔥 Want This (<span id="want-count"><?php echo $wantCount; ?></span>)</button>
                    </form>
                </div>
            </div>

            <ul class="list-group mb-4">
                <?php if (!empty($product['color'])): ?>
                    <li class="list-group-item"><strong>Color:</strong> <?php echo htmlspecialchars($product['color']); ?></li>
                <?php endif; ?>

                <?php if (!empty($product['size'])): ?>
                    <li class="list-group-item"><strong>Size:</strong> <?php echo htmlspecialchars($product['size']); ?></li>
                <?php endif; ?>

                <?php if (!empty($product['material'])): ?>
                    <li class="list-group-item"><strong>Material:</strong> <?php echo htmlspecialchars($product['material']); ?></li>
                <?php endif; ?>

                <?php if (!empty($product['dimensions'])): ?>
                    <li class="list-group-item"><strong>Dimensions:</strong> <?php echo htmlspecialchars($product['dimensions']); ?></li>
                <?php endif; ?>

                <?php if (!empty($product['brand'])): ?>
                    <li class="list-group-item"><strong>Brand:</strong> <?php echo htmlspecialchars($product['brand']); ?></li>
                <?php endif; ?>
            </ul>

            <?php
$productLink = "http://localhost:8080/shop-system/product.php?id=" . $product['id'];

$productMessage = urlencode(
"Hello OMEGA 👋

I'm interested in this product:

🛍️ " . $product['name'] . "
💰 Price: " . number_format($product['price'], 2) . " ETB

🔗 View Product:
" . $productLink
);
?>
<a href="https://t.me/jaino821?text=<?php echo $productMessage; ?>" target="_blank" class="btn btn-success btn-lg me-2">
    Ask About This Product
</a>
            <a href="/shop-system/shop.php" class="btn btn-outline-dark btn-lg">Back to Shop</a>
        </div>
    </div>

    <!-- COMMENTS SECTION -->
    <section class="mt-5" id="comments">
        <h3 class="mb-4">Customer Comments</h3>

        <div id="comment-message"></div>

        <div class="card shadow-sm border-0 p-4 mb-4">
            <h5 class="mb-3">Leave a Comment</h5>
            <form id="comment-form">
                <div class="mb-3">
                    <label class="form-label">Nickname</label>
                    <input type="text" name="nickname" class="form-control" value="<?php echo htmlspecialchars($savedNickname); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Comment</label>
                    <textarea name="comment" class="form-control" rows="4" required></textarea>
                </div>

                <input type="hidden" name="add_comment" value="1">
                <button type="submit" class="btn btn-dark">Post Comment</button>
            </form>
        </div>

        <div class="card shadow-sm border-0 p-4">
            <h5 class="mb-3">What people are saying</h5>

            <div id="comments-list">
                <?php if ($comments->num_rows > 0): ?>
                    <?php while ($row = $comments->fetch_assoc()): ?>
                        <div class="border-bottom pb-3 mb-3">
                            <h6 class="mb-1"><?php echo htmlspecialchars($row['nickname']); ?></h6>
                            <small class="text-muted"><?php echo $row['created_at']; ?></small>
                            <p class="mt-2 mb-0"><?php echo nl2br(htmlspecialchars($row['comment'])); ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p id="no-comments-text">No comments yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<script>
function showAlert(targetId, type, message) {
    const target = document.getElementById(targetId);
    target.innerHTML = `<div class="alert alert-${type} fade-alert">${message}</div>`;

    setTimeout(() => {
        const alertBox = target.querySelector('.fade-alert');
        if (alertBox) {
            alertBox.style.opacity = '0';
            setTimeout(() => {
                target.innerHTML = '';
            }, 500);
        }
    }, 2500);
}

document.querySelectorAll('.reaction-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(form);
        const button = form.querySelector('.reaction-btn');

        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            showAlert('reaction-message', data.status, data.message);

            if (data.love !== undefined) {
                document.getElementById('love-count').textContent = data.love;
                document.getElementById('like-count').textContent = data.like;
                document.getElementById('want-count').textContent = data.want;
            }

            button.classList.add('spark');
            setTimeout(() => button.classList.remove('spark'), 600);
        });
    });
});

document.getElementById('comment-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);

    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        showAlert('comment-message', data.status, data.message);

        if (data.status === "success") {
            const commentsList = document.getElementById('comments-list');
            const noCommentsText = document.getElementById('no-comments-text');

            if (noCommentsText) {
                noCommentsText.remove();
            }

            const newComment = document.createElement('div');
            newComment.className = "border-bottom pb-3 mb-3";
            newComment.innerHTML = `
                <h6 class="mb-1">${data.nickname}</h6>
                <small class="text-muted">${data.created_at}</small>
                <p class="mt-2 mb-0">${data.comment}</p>
            `;

            commentsList.prepend(newComment);

            form.querySelector('textarea[name="comment"]').value = '';
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>