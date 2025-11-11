<?php
session_start();
include 'connect.php';

// Protect the page
if (!isset($_SESSION['user_id']) || !isset($_SESSION['Username'])) {
    header('Location: loginUser.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle delete request (when user clicks delete)
if (isset($_GET['delete'])) {
    $post_id = intval($_GET['delete']);
    // Only delete if this post belongs to the logged-in user
    $sql_delete = "DELETE FROM posts WHERE id=? AND user_id=?";
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param('ii', $post_id, $user_id);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success text-center'>✅ Post deleted successfully.</div>";
    } else {
        $msg = "<div class='alert alert-danger text-center'>❌ Error deleting post: " . htmlspecialchars($stmt->error) . "</div>";
    }
    $stmt->close();
}

// Fetch only this user’s posts
$sql = "SELECT posts.*, user.Username, user.FullName
        FROM posts
        JOIN user ON posts.user_id = user.id
        WHERE posts.user_id = ?
        ORDER BY posts.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Posts - Blogsy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <style>
    body { background:#f8f9fa; }
    .post-card { border:none; border-radius:15px; overflow:hidden; transition:all 0.3s ease; }
    .card-img-top { max-height:300px; object-fit:cover; }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
  <h2 class="text-center mb-4">👤 My Posts</h2>

  <?php if (isset($msg)) echo $msg; ?>

  <div class="row">
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) { ?>
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="card post-card shadow-sm">
              <?php if (!empty($row['image_path'])) { ?>
                <img src="<?php echo htmlspecialchars($row['image_path']); ?>" class="card-img-top" alt="Post Image">
              <?php } ?>
              <div class="card-body">
                <h5 class="card-title text-dark"><?php echo htmlspecialchars($row['title']); ?></h5>
                <p class="card-text text-secondary" style="min-height:70px;"><?php echo substr(htmlspecialchars($row['content']), 0, 120) . '...'; ?></p>
                <p class="post-time mb-1"><small>Posted on <?php echo date("M d, Y", strtotime($row['created_at'])); ?></small></p>

                <div class="d-flex justify-content-between">
                  <a href="singlePost.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                  <a href="myPost.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a>
                </div>
              </div>
            </div>
          </div>
        <?php }
    } else {
        echo "<div class='col-12 text-center'><p>You haven’t created any posts yet.</p><a href='createPost.php' class='btn btn-primary'>Create New Post</a></div>";
    }
    ?>
  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>

<?php $stmt->close(); ?>
