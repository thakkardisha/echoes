<link src="assets/css/style.css" rel="stylesheet" type="text/css"/>
<?php 
include("includes/includedFiles.php");

$userId = $userLoggedIn->getId();

// ✅ Fetch liked songs with artist name properly
$query = "SELECT songs.*, artists.name AS artist_name FROM songs
          JOIN liked_songs ON songs.id = liked_songs.song_id
          JOIN artists ON songs.artist = artists.id
          WHERE liked_songs.user_id = '$userId'";

$result = mysqli_query($con, $query);

// Check for query errors
if (!$result) {
    die("Query failed: " . mysqli_error($con));
}

// ✅ Generate song ID array for tracklist
$songIdArray = [];
while ($row = mysqli_fetch_array($result)) {
    $songIdArray[] = $row['id'];
}
?>

<h1 class="pageHeadingBig">Liked Songs</h1>

<div class="tracklistContainer">
    <ul class="tracklist">
        <?php
        mysqli_data_seek($result, 0); // Reset result pointer to fetch data again
        
        if (mysqli_num_rows($result) > 0) {
            $i = 1; // ✅ Track counter added
            while ($row = mysqli_fetch_array($result)) {
                echo "<li class='tracklistRow'>
                        <div class='trackCount'>
                            <img class='play' src='assets/images/icons/play-white.png' 
                                 onclick='setTrack(\"" . $row['id'] . "\", tempPlaylist, true)'>
                            <span class='trackNumber'>$i</span> <!-- ✅ Track number added -->
                        </div>

                        <div class='trackInfo'>
                            <span class='trackName'>" . $row['title'] . "</span>
                            <span class='artistName'>" . $row['artist_name'] . "</span>
                        </div>

                        <div class='trackOptions'>
                            <input type='hidden' class='songId' value='" . $row['id'] . "'> <!-- ✅ Fix for more options menu -->
                            <img class='likeButton' src='assets/images/icons/liked.png' 
                                 onclick='toggleLike(" . $row['id'] . ", this)'>
                            <img class='optionsButton' src='assets/images/icons/more.png' 
                                 onclick='showOptionsMenu(this)'>
                        </div>

                        <div class='trackDuration'>
                            <span class='duration'>" . $row['duration'] . "</span>
                        </div>
                    </li>";
                $i++; // ✅ Increment track number
            }
        } else {
            echo "<span class='noResults'>No liked songs yet.</span>";
        }
        ?>
    </ul>
</div>

<script>
    var tempSongIds = <?php echo json_encode($songIdArray); ?>;
    tempPlaylist = JSON.parse(JSON.stringify(tempSongIds));
    console.log("Liked Songs Playlist:", tempPlaylist);
</script>

<!-- Options Menu -->
<nav class="optionsMenu">
    <input type="hidden" class="songId">
    <?php echo Playlist::getPlaylistDropdown($con, $userLoggedIn->getUsername()); ?>
    <div class="optionMenu item" onclick="downloadSong()">Download song</div>
</nav>

<?php include('includes/adComponent.php'); ?>
