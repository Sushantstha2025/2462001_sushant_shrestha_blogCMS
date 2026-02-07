<?php 
require_once '../config/db.php';
require_once '../includes/functions.php';

// 1. Check sessions
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit();
}

// 2. Fetch the current post to show in the form
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die("Post not found.");
}

// 3. CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

// 4. Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token validation failed.");
    }

    $title = $_POST['title'];
    $content = $_POST['content'];
    $image_path = $post['image_path']; // Keep the old filename by default

    // If the admin picks a NEW image file
    if (!empty($_FILES['image']['name'])) {
        $new_image_name = time() . '_' . $_FILES['image']['name'];
        $target = "../assets/uploads/" . $new_image_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            // Delete old image ONLY if it's not the placeholder/default image
            if (
                $post['image_path'] &&
                $post['image_path'] !== 'default.jpg' &&
                file_exists("../assets/uploads/" . $post['image_path'])
            ) {
                unlink("../assets/uploads/" . $post['image_path']);
            }
            $image_path = $new_image_name;
        } else {
            $error = "Failed to upload new image.";
        }
    }

    if (empty($error)) {
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, image_path = ? WHERE id = ?");
        if ($stmt->execute([$title, $content, $image_path, $id])) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Failed to update database.";
        }
    }
}

include '../includes/header.php'; 
?>

<div class="main-content">
    <div class="form-container">
        <h1>Edit Blog Post</h1>

        <?php if ($error): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <div class="form-group">
                <label>Post Title</label>
                <input type="text" name="title" value="<?= e($post['title']) ?>" required>
            </div>

            <div class="form-group">
                <label>Current Featured Image</label>
                <div style="margin-bottom: 15px;">
                    <?php if ($post['image_path']): ?>
                        <img src="../assets/uploads/<?= e($post['image_path']) ?>" style="width: 180px; border-radius: 8px; border: 2px solid #eee; display: block;">
                    <?php else: ?>
                        <img src="../assets/uploads/placeholder.jpg" style="width: 180px; border-radius: 8px; display: block;">
                    <?php endif; ?>
                </div>
                
                <label style="font-size: 0.9rem; color: #666;">Replace Image (Optional):</label>
                <input type="file" name="image" accept="image/*">
            </div>

            <div class="form-group">
                <label>Content</label>
                <textarea name="content" required><?= e($post['content']) ?></textarea>
            </div>

            <div style="display: flex; gap: 15px; align-items: center; margin-top: 30px;">
                <button type="submit" class="btn btn-update">Update Blog</button>
                <a href="index.php" class="btn btn-back">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>