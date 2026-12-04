<?php
include 'includes/db.php';

$messageStatus = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $message = htmlspecialchars($_POST['message']);

    if (!empty($name) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO messages (name, message) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $message);

        if ($stmt->execute()) {
            $messageStatus = "Message sent successfully!";
        } else {
            $messageStatus = "Failed to send message.";
        }
    } else {
        $messageStatus = "Please fill all fields.";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <h1 class="mb-4">Contact Us</h1>

    <?php if (!empty($messageStatus)): ?>
        <div class="alert alert-info"><?php echo $messageStatus; ?></div>
    <?php endif; ?>

    <div class="card p-4 shadow-sm">
        <form method="POST">
            <div class="mb-3">
                <label>Your Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Your Message</label>
                <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>

            <button class="btn btn-dark">Send Message</button>
        </form>
    </div>

    <div class="mt-4">
        <a href="https://t.me/" target="_blank" class="btn btn-success">
            <i class="bi bi-telegram"></i> Or Message us on Telegram
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>