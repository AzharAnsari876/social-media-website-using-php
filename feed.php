<?php
session_start();
include 'connect.php';

/* ----------------------------
   Search Logic
---------------------------- */
$searchTerm = '';

if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    $searchTerm = trim($_GET['query']);

    // ✅ Correct JOIN and ORDER BY
    $sql = "SELECT posts.*, user.Username, user.FullName 
            FROM posts
            JOIN user ON posts.user_id = user.id
            WHERE posts.title LIKE '%$searchTerm%'
               OR posts.content LIKE '%$searchTerm%'
               OR user.Username LIKE '%$searchTerm%'
            ORDER BY posts.id DESC";
} else {
    // ✅ Show all posts by default
    $sql = "SELECT posts.*, user.Username, user.FullName 
            FROM posts
            JOIN user ON posts.user_id = user.id
            ORDER BY posts.id DESC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blogsy Feed</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .post-card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      transition: all 0.3s ease;
    }
    .post-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .card-img-top {
      max-height: 300px;
      object-fit: cover;
    }
    .card-body {
      padding: 20px;
    }
    .author {
      font-weight: 600;
      color: #007bff;
    }
    .post-time {
      color: #888;
      font-size: 0.9rem;
    }
    .btn-create {
      position: fixed;
      bottom: 30px;
      right: 30px;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      font-size: 28px;
      line-height: 38px;
      padding: 0;
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
  <h2 class="text-center mb-4">
    <?php echo $searchTerm ? "🔍 Results for '<em>" . htmlspecialchars($searchTerm) . "</em>'" : "📰 Latest Posts"; ?>
  </h2>

  <div class="row">
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) { ?>
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="card post-card shadow-sm">
              
              <!-- Image -->
              <?php if (!empty($row['blogImage'])) { ?>
                <img src="<?php echo htmlspecialchars($row['blogImage']); ?>" 
                     class="card-img-top" alt="Post Image">
              <?php } ?>

              <!-- Post Body -->
              <div class="card-body">
                <h5 class="card-title text-dark"><?php echo htmlspecialchars($row['title']); ?></h5>
                <p class="card-text text-secondary" style="min-height: 70px;">
                  <?php echo substr(htmlspecialchars($row['content']), 0, 120) . '...'; ?>
                </p>

                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <span class="author"><?php echo htmlspecialchars($row['Username']); ?></span><br>
                    <small class="post-time">Post #<?php echo $row['id']; ?></small>
                  </div>
                  <a href="mypost.php" class="btn btn-sm btn-outline-primary">Read More</a>
                </div>
              </div>
            </div>
          </div>
        <?php }
    } else {
        echo "<div class='col-12 text-center'><p>No posts found.</p></div>";
    }
    ?>
  </div>
</div>

<!-- Floating “+” button -->
<?php if (isset($_SESSION['Username'])) { ?>
  <a href="createPost.php" class="btn btn-primary btn-create shadow">+</a>
<?php } ?>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>
</body>
</html>

<?php include 'footer.php'; ?>
