<?php
// db_conn.php
$servername = "localhost";
$username = "root"; // change if different
$password = ""; // change if you set a root password
$dbname = "classstudent_db";


$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}
// optional: set charset
$conn->set_charset('utf8mb4');
?>