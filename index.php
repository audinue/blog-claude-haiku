<?php
try {
    $db = new PDO('sqlite:' . __DIR__ . '/blog.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $db->query('SELECT id, title, content, created, updated FROM posts');
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Posts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Blog Posts</h1>
        <a href="create.php" class="btn-add">+ Create Post</a>
        
        <?php if (count($posts) > 0): ?>
            <table class="posts-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($post['title']); ?></td>
                            <td><?php echo htmlspecialchars(substr($post['content'], 0, 50)) . '...'; ?></td>
                            <td><?php echo $post['created']; ?></td>
                            <td><?php echo $post['updated']; ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn-edit">Edit</a>
                                <a href="delete.php?id=<?php echo $post['id']; ?>" class="btn-delete">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-posts">No posts yet. <a href="create.php">Create one now!</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
