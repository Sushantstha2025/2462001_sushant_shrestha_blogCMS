<?php 
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }

if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) { die("CSRF Failed"); }

    $title = $_POST['title'];
    $content = $_POST['content'];
    $image_name = "default.jpg";

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/" . $image_name);
    }

    $stmt = $pdo->prepare("INSERT INTO posts (admin_id, title, content, image_path) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['admin_id'], $title, $content, $image_name]);
    header("Location: index.php");
    exit();
}
include '../includes/header.php'; 
?>
<h2>Create Post</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    <input type="text" name="title" placeholder="Title" required><br><br>
    <input type="file" name="image" accept="image/*"><br><br>
    <textarea name="content" placeholder="Content..." required></textarea><br><br>
    <button type="submit">Publish</button>
</form>
<?php include '../includes/footer.php'; ?>