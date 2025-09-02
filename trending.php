<?php
include("includes/includedFiles.php");

// Fetch top 7 songs based on plays
$songsQuery = mysqli_query($con, "SELECT * FROM songs ORDER BY plays DESC LIMIT 7");

// ✅ Store song IDs before processing them
$songIdArray = [];
while ($row = mysqli_fetch_array($songsQuery)) {
    $songIdArray[] = $row['id'];
}

// Reset result pointer so we can use it again in the loop
mysqli_data_seek($songsQuery, 0);
?>

<div class="tracklistContainer">
    <h1 class="pageHeadingBig">Trending Songs</h1>
    <ul class="tracklist">
        
        <?php
        $i = 1;
        while ($row = mysqli_fetch_array($songsQuery)) {
            $song = new Song($con, $row['id']);
            $artist = $song->getArtist();

            // Check if the song is already liked
            $userId = $userLoggedIn->getId();
            $checkLikedQuery = mysqli_query($con, "SELECT * FROM liked_songs WHERE user_id='$userId' AND song_id='" . $row['id'] . "'");
            $isLiked = mysqli_num_rows($checkLikedQuery) > 0;

            // Set the like button image based on whether the song is liked
            $likeButtonSrc = $isLiked ? "assets/images/icons/liked.png" : "assets/images/icons/not-liked.png";

            echo "<li class='tracklistRow'>
                <div class='trackCount'>
                    <img class='play' src='assets/images/icons/play-white.png' onclick='setTrack(\"" . $song->getId() . "\", tempPlaylist, true)'>
                    <span class='trackNumber'>$i</span>
                </div>

                <div class='trackInfo'>
                    <span class='trackName'>" . $song->getTitle() . "</span>
                    <span class='artistName'>" . $artist->getName() . "</span>
                </div>

                <div class='trackOptions'>
                    <input type='hidden' class='songId' value='" . $song->getId() . "'>

                    <!-- Like Button -->
                    <img class='likeButton' src='$likeButtonSrc' onclick='toggleLike(" . $song->getId() . ", this)'>

                    <img class='optionsButton' src='assets/images/icons/more.png' onclick='showOptionsMenu(this)'>
                </div>

                <div class='trackDuration'>
                    <span class='duration'>" . $song->getDuration() . "</span>
                </div>
            </li>";

            $i++;
        }
        ?>

    </ul>
</div>

<script>
    var tempSongIds = <?php echo json_encode($songIdArray); ?>;
    tempPlaylist = JSON.parse(JSON.stringify(tempSongIds));
    console.log("Trending Playlist:", tempPlaylist);
</script>

<nav class="optionsMenu">
    <input type="hidden" class="songId">
    <?php echo Playlist::getPlaylistDropdown($con, $userLoggedIn->getUsername()); ?>
    <div class="optionMenu item" onclick="downloadSong()">Download song</div>
</nav>

<?php include('includes/adComponent.php'); ?>