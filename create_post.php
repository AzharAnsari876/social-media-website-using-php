<?php

include 'navbar.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if(!isset($_SESSION['Username'])){
    header('location: loginUser.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Welcome to Create Post</h1>

</body>
</html>

