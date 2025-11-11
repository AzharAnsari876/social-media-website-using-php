<?php
session_start();
include 'connect.php';

// Protect: only logged-in users can save posts
if (!isset($_SESSION['Username'])) {
    header('Location: loginUser.php');
    exit;
}

// Make sure the form was submitted properly
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];  // from session
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // ===== Handle Image Upload =====
    $image_name = $_FILES['blogImage']['name'];
    $tmp_name = $_FILES['blogImage']['tmp_name'];
    $folder = "uploads/";

    // Create uploads folder if not exists
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // If user uploaded an image
    if (!empty($image_name)) {
        // create a unique filename (avoid overwriting)
        $unique_name = time() . "_" . basename($image_name);
        $image_path = $folder . $unique_name;

        // Move image from temp folder to uploads folder
        if (move_uploaded_file($tmp_name, $image_path)) {
            // File uploaded successfully
        } else {
            echo "<p style='color:red;'>⚠️ Error uploading image.</p>";
            exit;
        }
    } else {
        $image_path = '';  // optional image
    }

    // ===== Save to Database =====
    $sql = "INSERT INTO posts (user_id, title, content, image_path)
            VALUES ('$user_id', '$title', '$content', '$image_path')";

    if ($conn->query($sql) === TRUE) {
        echo "<h3 style='color:green; text-align:center;'>✅ Post created successfully!</h3>";
        echo "<div style='text-align:center; margin-top:10px;'>
                <a href='feed.php' class='btn btn-success'>Go to Feed</a>
              </div>";
    } else {
        echo "<p style='color:red;'>Database Error: " . $conn->error . "</p>";
    }

} else {
    header("Location: createPost.php");
    exit;
}
?>
