<?php
try {
    $db = new PDO('sqlite:' . __DIR__ . '/blog.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $id = $_GET['id'] ?? '';
    
    if (empty($id)) {
        header('Location: index.php');
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = $db->prepare('DELETE FROM posts WHERE id = ?');
        $stmt->execute([$id]);
        header('Location: index.php');
        exit;
    }
    
    // Get post title
    $stmt = $db->prepare('SELECT title FROM posts WHERE id = ?');
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$post) {
        header('Location: index.php');
        exit;
    }
} catch (Exception $e) {
    $error = 'Error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Delete Post</h1>
        
        <?php if (isset($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        
        <div class="confirm-box">
            <p>Are you sure do you want to delete <strong><?php echo htmlspecialchars($post['title']); ?></strong>?</p>
            
            <form method="POST" class="confirm-actions">
                <button type="submit" class="btn-delete-confirm">Yes, Delete</button>
                <a href="index.php" class="btn-cancel">No, Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
