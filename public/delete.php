<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

// check if admin is logged in and if the post id exist
if (isset($_SESSION['admin_id']) && isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Fetch image path so we can delete the file from assets/uploads/
    $stmt = $pdo->prepare("SELECT image_path FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch();

    // delete the image
    if ($post && $post['image_path'] && file_exists("../assets/uploads/" . $post['image_path'])) {
        unlink("../assets/uploads/" . $post['image_path']);
    }

    // 2. Delete the record from the database
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit();