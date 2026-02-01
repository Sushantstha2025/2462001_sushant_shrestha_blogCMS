<?php

function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
?>