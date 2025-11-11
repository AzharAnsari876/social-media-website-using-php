<?php
session_start();
include 'connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['Username'])) {
    header('Location: loginUser.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$errors = [];
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';

    if ($title === '') {
        $errors[] = "Title is required.";
    }
    if ($content === '') {
        $errors[] = "Content is required.";
    }

    // Prepare default image path (null if no image)
    $image_path = null;

    // Handle file upload if present
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['image'];

        // Basic checks
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "There was an error uploading the file.";
        } else {
            // Validate file type and size
            $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $finfoType = mime_content_type($file['tmp_name']);
            $maxSize = 2 * 1024 * 1024; // 2 MB

            if (!in_array($finfoType, $allowedMime)) {
                $errors[] = "Only JPG, PNG, GIF, and WEBP images are allowed.";
            } elseif ($file['size'] > $maxSize) {
                $errors[] = "File size must be less than 2MB.";
            } else {
                // Ensure uploads dir exists
                $uploadDir = __DIR__ . '/uploads';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                // Generate a unique filename to avoid collisions
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                $targetPath = $uploadDir . '/' . $filename;

                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    // Save relative path to DB (so it works in browser)
                    $image_path = 'uploads/' . $filename;
                } else {
                    $errors[] = "Failed to move uploaded file.";
                }
            }
        }
    }

    // If no errors, insert into DB (prepared statement)
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO posts (user_id, title, content, image_path, created_at) VALUES (?, ?, ?, ?, NOW())");
        if ($stmt === false) {
            $errors[] = "Prepare failed: " . htmlspecialchars($conn->error);
        } else {
            // If image_path is null, bind as NULL
            $img_bind = $image_path !== null ? $image_path : null;
            $stmt->bind_param('isss', $user_id, $title, $content, $img_bind);

            if ($stmt->execute()) {
                $success = "Post created successfully.";
                // Redirect to my posts or single post
                header('Location: myPost.php');
                exit;
            } else {
                $errors[] = "Insert failed: " . htmlspecialchars($stmt->error);
                // Optionally remove uploaded file if DB insert failed
                if ($image_path !== null && file_exists(__DIR__ . '/' . $image_path)) {
                    @unlink(__DIR__ . '/' . $image_path);
                }
            }
            $stmt->close();
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Create Post</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <style>
    body { background:#f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .container { max-width: 800px; margin-top: 40px; }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container shadow-sm bg-white p-4 rounded">
  <h3>Create a new post</h3>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>

  <form action="createPost.php" method="POST" enctype="multipart/form-data">
    <div class="form-group">
      <label for="title">Title</label>
      <input id="title" name="title" class="form-control" value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>" required>
    </div>

    <div class="form-group">
      <label for="content">Content</label>
      <textarea id="content" name="content" class="form-control" rows="6" required><?php echo isset($content) ? htmlspecialchars($content) : ''; ?></textarea>
    </div>

    <div class="form-group">
      <label for="image">Featured Image (optional) — JPG, PNG, GIF, WEBP (max 2MB)</label>
      <input type="file" id="image" name="image" class="form-control-file" accept="image/*">
    </div>

    <button type="submit" class="btn btn-primary">Publish</button>
    <a href="myPost.php" class="btn btn-secondary">Back to My Posts</a>
  </form>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
