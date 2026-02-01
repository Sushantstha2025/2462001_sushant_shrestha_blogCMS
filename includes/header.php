<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogging CMS</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        
        <?php 
        if(isset($_SESSION['admin_id'])): 
        ?>
            <a href="add.php">Create Post</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Admin Login</a>
        <?php endif; ?>
    </nav>
    <hr>
    
    <div class="main-content">