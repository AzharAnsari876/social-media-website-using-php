<?php
include 'connect.php';
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST"){ 
    $fullName = trim($_POST['FullName']);
    $username = trim($_POST['Username']);
    $department = trim($_POST['Department']);
    $password = trim($_POST['Password']);
} else {
    header('location: registerUser.php');
    exit;
}

// 1️⃣ Check if username already exists
$checkUser = "SELECT * FROM User WHERE Username = '$username'";
$result = $conn->query($checkUser);

if ($result->num_rows > 0) {
    // Username already exists
    echo "<h3 style='color:red; text-align:center;'>⚠️ Username already taken. Please choose another.</h3>";
    echo "<a href='registerUser.php'>Go Back</a>";
    exit;
}

// 2️⃣ Insert new user if unique
$sql = "INSERT INTO User (FullName, Username, Password)
        VALUES ('$fullName','$username','$password')";

if($conn->query($sql) === TRUE){
    // Create session after registration (auto-login)
    $_SESSION['Username'] = $username;
    header('location: createPost.php');
    exit;
} else {
    echo "Error: " . $conn->error;
}
?>
