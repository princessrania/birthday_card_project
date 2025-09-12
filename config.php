<?php
$host = "localhost"; // Change to InfinityFree DB host when online
$user = "root";      // Change to InfinityFree DB username
$pass = "";          // Change to InfinityFree DB password
$dbname = "birthday_card_project"; // Change to InfinityFree DB name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
