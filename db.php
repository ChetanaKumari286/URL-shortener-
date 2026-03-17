<?php
$conn = new mysqli("localhost", "root", "", "url_shortener");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>