<?php

include("../../config.php");
include("C:/xampp/htdocs/echoes/includes/classes/Song.php");
include("C:/xampp/htdocs/echoes/includes/classes/Artist.php");


$genreId = $_GET['genreId'];
$sort = $_GET['sort'] ?? '';
$artist = $_GET['artist'] ?? '';
$duration = $_GET['duration'] ?? '';

$query = "SELECT id FROM songs WHERE genre='$genreId'";

// Apply filters
if ($artist) {
    $query .= " AND artist='$artist'";
}
if ($duration) {
    if ($duration == "short") {
        $query .= " AND duration < 180";
    } elseif ($duration == "medium") {
        $query .= " AND duration BETWEEN 180 AND 300";
    } elseif ($duration == "long") {
        $query .= " AND duration > 300";
    }
}

// Apply sorting
if ($sort == "new") {
    $query .= " ORDER BY id DESC";
} elseif ($sort == "old") {
    $query .= " ORDER BY id ASC";
} elseif ($sort == "mostPlayed") {
    $query .= " ORDER BY plays DESC";
}


$result = mysqli_query($con, $query);

if(mysqli_num_rows($result) == 0) {
    echo "<span class='noResults'>No songs found.</span>";
} else {
    $i = 1;
    while($row = mysqli_fetch_array($result)) {
        $song = new Song($con, $row['id']);
        $artist = $song->getArtist();

        echo "<li class='tracklistRow'>
                <div class='trackCount'>
                    <img class='play' src='assets/images/icons/play-white.png' onclick='setTrack(\"" . $song->getId() . "\", tempPlaylist, true)'>
                    <span class='trackNumber'>$i</span>
                </div>
                <div class='trackInfo'>
                    <span class='trackName'>" . $song->getTitle() . "</span>
                    <span class='artistName'>" . $artist->getName() . "</span>
                </div>
              </li>";
        $i++;
    }
}
?>
