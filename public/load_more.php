<?php  
require_once '../config/db.php';
require_once '../includes/functions.php';

$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
$limit = 5;

// Force integers for the SQL engine
$stmt = $pdo->prepare("SELECT posts.*, admins.username 
                       FROM posts 
                       JOIN admins ON posts.admin_id = admins.id 
                       ORDER BY posts.created_at DESC 
                       LIMIT :limit OFFSET :offset");

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

// (importnant) Only echo HTML if there are ACTUALLY posts
if(count($posts) > 0){
    foreach ($posts as $post) {
        ?>
        <div class="post">
            <div class="post-image">
                <a href="post.php?id=<?= $post['id'] ?>">
                    <img src="../assets/uploads/<?= e($post['image_path'] ?: 'placeholder.jpg') ?>">
                </a>
            </div>
            <h2><?= e($post['title']) ?></h2>
            <p><?= e(substr($post['content'], 0, 150)) ?>...</p>
            <div style="padding: 0 20px 15px 20px;">
                <a href="post.php?id=<?= $post['id'] ?>" class="read-more-link">Read Full Blog →</a>
            </div>
        </div>
        <?php
    }
} else {
    // If count is 0, send the STOP signal immediately
    echo "";
}
?>