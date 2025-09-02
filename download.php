<?php
include("includes/config.php"); // Include database connection

if (!isset($_GET['songId'])) {
    die("Invalid request");
}

$songId = $_GET['songId'];

// Fetch song path from DB (Make sure 'path' column exists in 'songs' table)
$songQuery = mysqli_query($con, "SELECT path FROM songs WHERE id='$songId'");

if (mysqli_num_rows($songQuery) == 0) {
    die("Song not found");
}

$song = mysqli_fetch_array($songQuery);
$filePath = $song['path']; // Fetch song path

if (!file_exists($filePath)) {
    die("File not found.");
}

// Set headers for file download
header('Content-Description: File Transfer');
header('Content-Type: audio/mpeg'); // Modify if needed
header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filePath));

flush(); // Flush system output buffer
readfile($filePath);
exit;
?>
