<?php
$servername = "localhost";
$username = "brighte6_brighterfuture";  
$password = "Eb3/37837/18";      
$dbname = "brighte6_brighterfuture";  
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
