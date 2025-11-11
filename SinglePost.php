<?php
session_start();
include 'connect.php';

// Ensure an ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<h3 style='text-align:center; color:red;'>⚠️ No post selected!</h3>";
    exit;
}

$post_id = intval($_GET['id']); // convert to integer for safety

// Fetch that single post along with author info
$sql = "SELECT posts.*, user.Username, user.FullName
        FROM posts
        JOIN user ON posts.user_id = user.id
        WHERE posts.id = '$post_id'";

$result = $conn->query($sql);

// If no such post
if ($result->num_rows == 0) {
    echo "<h3 style='text-align:center; color:red;'>⚠️ Post not found!</h3>";
    exit;
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($row['title']); ?> - Blogsy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .post-container {
      max-width: 800px;
      margin: 60px auto;
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .post-img {
      width: 100%;
      max-height: 400px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 20px;
    }
    .post-title {
      font-weight: 700;
      margin-bottom: 15px;
    }
    .post-author {
      color: #007bff;
      font-weight: 500;
    }
    .post-meta {
      font-size: 0.9rem;
      color: gray;
    }
    .post-content {
      font-size: 1.05rem;
      color: #444;
      line-height: 1.6;
      white-space: pre-wrap;
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
  <div class="post-container">
    <?php if (!empty($row['image_path'])) { ?>
      <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="Post Image" class="post-img">
    <?php } ?>

    <h2 class="post-title"><?php echo htmlspecialchars($row['title']); ?></h2>

    <p class="post-meta">
      By <span class="post-author"><?php echo htmlspecialchars($row['FullName']); ?></span>
      (<?php echo htmlspecialchars($row['Username']); ?>)
      <br>
      <small>Posted on <?php echo date("F d, Y h:i A", strtotime($row['created_at'])); ?></small>
    </p>

    <hr>
    <p class="post-content"><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>
</body>
</html>


<?php include 'footer.php'; ?>