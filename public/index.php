<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
include '../includes/header.php';

// We keep this PHP search logic as a "fallback" in case JS is disabled
$search = $_GET['search'] ?? '';

if ($search) {
    $sql = "SELECT posts.*, admins.username 
            FROM posts 
            JOIN admins ON posts.admin_id = admins.id 
            WHERE posts.title LIKE ? 
               OR posts.content LIKE ? 
               OR admins.username LIKE ?
            ORDER BY posts.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $sql = "SELECT posts.*, admins.username 
            FROM posts 
            JOIN admins ON posts.admin_id = admins.id 
            ORDER BY posts.created_at DESC LIMIT 5";
    $stmt = $pdo->query($sql);
}
?>

<h1>Latest Blogs</h1>

<div style="margin-bottom: 30px; display: flex; gap: 10px;">
    <input type="text" id="live-search" placeholder="Type to search blogs..."
        style="flex: 1; padding: 12px; border: 1px solid #ccc; border-radius: 5px;">

    <button type="button" style="padding: 12px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: default;">
        Search
    </button>
</div>

<!-- UPDATED SECTION STARTS HERE -->
<div id="post-list">
    <?php if ($stmt->rowCount() > 0):
        while ($row = $stmt->fetch()): ?>
            <div class="post">
                <div class="post-image">
                    <?php if (!empty($row['image_path'])): ?>
                        <img src="../assets/uploads/<?= e($row['image_path']) ?>">
                    <?php else: ?>
                        <img src="../assets/uploads/default.jpg">
                    <?php endif; ?>
                </div>

                <h2><?= e($row['title']) ?></h2>
                <p><small>By: <b><?= e($row['username']) ?></b> on <?= $row['created_at'] ?></small></p>
                <p><?= e(substr($row['content'], 0, 150)) ?>...</p>
                <div style="padding: 0 20px 15px 20px;">
                    <a href="post.php?id=<?= $row['id'] ?>" class="read-more-link">Read Full Blog →</a>
                </div>

                <?php if (isset($_SESSION['admin_id'])): ?>
                    <div class="admin-controls">
                        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile;
    else: ?>
    <?php endif; ?>
</div>
<!-- UPDATED SECTION ENDS HERE -->

<div id="load-more-container" style="text-align: center; margin: 20px; <?= $search ? 'display:none;' : '' ?>">
    <button id="load-more-btn">Load More Posts</button>
</div>

<?php include '../includes/footer.php'; ?>