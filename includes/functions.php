<?php

function sanitize($data) {
    return htmlspecialchars(trim($data));
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}
?>