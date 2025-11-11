<?php
include 'navbar.html';
?>

<?php
if (isset($_POST['submit'])) {
    if (!file_exists('uploads')) {
        mkdir('uploads', 0777, true);
    }

    $file = $_FILES['file'];

    if ($file['error'] === 0) {
        $fileName = basename($file['name']);
        $targetFile = 'uploads/' . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            echo "<h3 style='color:green;'>File uploaded successfully!</h3>";
            echo "<p><strong>File Name:</strong> $fileName</p>";
            echo "<p><strong>File Path:</strong> <code>$targetFile</code></p>";

            // Show file preview if image
            $fileType = mime_content_type($targetFile);
            if (strpos($fileType, 'image') !== false) {
                echo "<h4>Preview:</h4>";
                echo "<img src='$targetFile' alt='Uploaded Image' style='max-width:400px; border:1px solid #ccc;'>";
            } else {
                echo "<p>File uploaded, but preview only works for images.</p>";
                echo "<a href='$targetFile' target='_blank'>Open File</a>";
            }
        } else {
            echo "<p style='color:red;'>Error uploading file.</p>";
        }
    } else {
        echo "<p style='color:red;'>No file selected or upload error.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple File Upload</title>
    <style>
        navbar {
            margin-top:0;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            text-align: center;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input[type="file"] {
            margin: 10px 0;
        }
        input[type="submit"] {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<h2>Upload a File</h2>
<form action="upload.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required><br>
    <input type="submit" name="submit" value="Upload">
</form>
<?php include 'footer.html'; ?>
</body>
</html>
