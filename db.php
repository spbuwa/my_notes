<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lecture_notes_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>