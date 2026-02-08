<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
include '../includes/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit();
}

// Fetch the full post from the database
$stmt = $pdo->prepare("SELECT posts.*, admins.username 
                       FROM posts 
                       JOIN admins ON posts.admin_id = admins.id 
                       WHERE posts.id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    echo "<div class='main-content'><h1>Post not found.</h1></div>";
} else {
?>
    <div class="main-content">
        <article class="full-post">
            <header class="post-header">
                <h1><?= e($post['title']) ?></h1>
                <p class="post-meta">Published by <b><?= e($post['username']) ?></b> on <?= $post['created_at'] ?></p>
            </header>

            <?php if (!empty($post['image_path'])): ?>
                <div class="full-post-image">
                    <img src="../assets/uploads/<?= e($post['image_path']) ?>" style="width:100%; max-height:500px; object-fit:cover; border-radius:12px;">
                </div>
            <?php endif; ?>

            <div class="post-body" style="margin-top: 30px; line-height: 1.8; font-size: 1.1rem; white-space: pre-wrap;">
                <?= e($post['content']) ?>
            </div>

            <div style="margin-top: 40px;">
                <a href="index.php" class="btn btn-back">← Back to Feed</a>
            </div>
        </article>
    </div>
<?php 
}
include '../includes/footer.php'; 
?>