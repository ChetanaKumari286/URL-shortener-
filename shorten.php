<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

if (!isset($_POST['url']) || empty($_POST['url'])) {
    echo "No URL received";
    exit();
}

$long_url = $conn->real_escape_string($_POST['url']);

$short_code = substr(md5(time()), 0, 6);

$sql = "INSERT INTO urls (long_url, short_code) 
        VALUES ('$long_url', '$short_code')";

if ($conn->query($sql) === TRUE) {
    echo "Short URL: http://localhost/url-shortener/redirect.php?code=$short_code";
    echo "<br><br><a href='redirect.php?code=$short_code'>Open Short URL</a>";
} else {
    echo "Error: " . $conn->error;
}
?>