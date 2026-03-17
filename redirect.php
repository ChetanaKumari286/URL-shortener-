<?php
include "db.php";

$code = $_GET['code'];

$result = $conn->query("SELECT * FROM urls WHERE short_code='$code'");

if ($result->num_rows > 0) {

    $row = $result->fetch_assoc();

    $conn->query("UPDATE urls SET clicks = clicks + 1 WHERE short_code='$code'");

    header("Location: " . $row['long_url']);
    exit();

} else {
    echo "Invalid URL";
}
?>