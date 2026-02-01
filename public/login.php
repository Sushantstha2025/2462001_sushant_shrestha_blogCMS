<?php 
require_once '../config/db.php';
require_once '../includes/functions.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token validation failed.");
    }

    $user = $_POST['username'];
    $pass = $_POST['password']; // User input

    // password_verify compares the raw $pass to the $admin['password'] hash
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$user]);
    $admin = $stmt->fetch();

    if ($admin) {
        // DEBUG: Uncomment the line below to see if the hash from DB matches what you expect
        // die("DB Hash: " . $admin['password']); 

        if (password_verify($pass, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['username'] = $admin['username'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Password verify failed. Double-check your typing.";
        }
    } else {
        $error = "Username not found.";
    }
}
include '../includes/header.php'; 
?>
<h2>Admin Login</h2>
<?php if ($error) echo "<p style='color:red;'>".e($error)."</p>"; ?>
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login as Admin</button>
</form>
<?php include '../includes/footer.php'; ?>