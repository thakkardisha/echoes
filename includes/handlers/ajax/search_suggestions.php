<?php
    $server = "localhost";
    $user ="root";
    $password = "";
    $db = "echoes";

    $con = mysqli_connect($server, $user, $password, $db);
?>

<?php
if (!isset($_GET['term'])) {
    exit("Access denied");
}

$term = mysqli_real_escape_string($con, $_GET['term']);

$suggestions = [];

// Fetch Songs
$songsQuery = mysqli_query($con, "SELECT title FROM songs WHERE title LIKE '$term%' LIMIT 5");
while ($row = mysqli_fetch_assoc($songsQuery)) {
    $suggestions[] = ["type" => "Song", "name" => $row['title']];
}

// Fetch Artists
$artistsQuery = mysqli_query($con, "SELECT name FROM artists WHERE name LIKE '$term%' LIMIT 5");
while ($row = mysqli_fetch_assoc($artistsQuery)) {
    $suggestions[] = ["type" => "Artist", "name" => $row['name']];
}

// Fetch Albums
$albumsQuery = mysqli_query($con, "SELECT title FROM albums WHERE title LIKE '$term%' LIMIT 5");
while ($row = mysqli_fetch_assoc($albumsQuery)) {
    $suggestions[] = ["type" => "Album", "name" => $row['title']];
}

// Fetch Genres
$genresQuery = mysqli_query($con, "SELECT name FROM genres WHERE name LIKE '$term%' LIMIT 5");
while ($row = mysqli_fetch_assoc($genresQuery)) {
    $suggestions[] = ["type" => "Genre", "name" => $row['name']];
}

// Return JSON only for AJAX requests
header('Content-Type: application/json');
echo json_encode($suggestions);
?>
