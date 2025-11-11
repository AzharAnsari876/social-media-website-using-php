<?php

$conn = new mysqli("localhost", "root", "", "BlogApplication", "3307");

//checking the connection: 
if($conn->connect_error){
    die("Connection failed: ". $conn->connect_error);
}


?>