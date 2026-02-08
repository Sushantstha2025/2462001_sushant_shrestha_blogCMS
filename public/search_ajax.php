<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

$q = $_GET['q'] ?? '';

$stmt = $pdo->prepare("SELECT posts.*, admins.username FROM posts 
                       JOIN admins ON posts.admin_id = admins.id 
                       WHERE posts.title LIKE ? 
                       ORDER BY posts.created_at DESC");
$stmt->execute(['%' . $q . '%']);  // partial matching
$results = $stmt->fetchAll();

if($results) {
    foreach($results as $row) {
        echo '<div class="post">';
        
        $img = !empty($row['image_path']) ? $row['image_path'] : 'default.jpg';
        echo '<div class="post-image"><img src="../assets/uploads/'.$img.'"></div>';
        
        echo '<h2>'.e($row['title']).'</h2>';
        echo '<p><small>By: <b>'.e($row['username']).'</b></small></p>';
        echo '<p>'.e(substr($row['content'], 0, 150)).'...</p>';
        
        echo '<div style="padding: 0 20px 15px 20px;">';
        echo '<a href="post.php?id='.$row['id'].'" class="read-more-link">Read Full Blog →</a>';
        echo '</div>';

        if (isset($_SESSION['admin_id'])) {
            echo '<div class="admin-controls">';
            echo '<a href="edit.php?id=' . $row['id'] . '">Edit</a>';
            echo '<a href="delete.php?id=' . $row['id'] . '" onclick="return confirm(\'Are you sure?\')">Delete</a>';
            echo '</div>';
        }

        echo '</div>';
    }
} else {
    echo "<div class='no-results'><p>No blogs found matching '".e($q)."'</p></div>";
}