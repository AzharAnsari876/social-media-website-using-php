<?php

include 'connect.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){ 

    $Username = trim($_POST['Username']);
    $Password = $_POST['password'];

} 

session_start();

$sql = "SELECT * FROM User WHERE Username = '$Username' AND Password = '$Password'";

$result = $conn->query($sql);

if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $_SESSION['Username'] = $row['Username'];
    $_SESSION['Password'] = $row['Password'];
    $_SESSION['user_id'] = $row['id'];
    
    header('location: createPost.php');
    
} else {
    echo "Invalid User";
}




?>