<?php include("includes/includedFiles.php");


if(isset($_GET['id'])) {
	$playlistId = $_GET['id'];
}
else {
	header("Location: index.php");
}

$playlist = new Playlist($con, $playlistId);
$owner = new User($con, $playlist->getOwner());
?>

<div class="entityInfo">

	<div class="leftSection">
		<div class="playlistImage">
			
			<img src="assets/images/icons/playlist1.jpeg">

		</div>
		
	</div>

	<div class="rightSection">
		<h2><?php echo $playlist->getName(); ?></h2>  <!-- playlist's name which is given by user -->
		<p>By <?php echo $playlist->getOwner(); ?></p> <!-- User's name-->
		<p><?php echo $playlist->getNumberOfSongs(); ?> songs</p>
		<button class="button" onclick="deletePlaylist('<?php echo $playlistId; ?>')">DELETE PLAYLIST</button>

	</div>

</div>


<?php
// ✅ Ensure playlistId is received properly
if(isset($_GET['id'])) {
    $playlistId = $_GET['id'];

    // ✅ Fetch songs in the playlist
    $query = "SELECT songs.* FROM songs 
              JOIN playlistSongs ON songs.id = playlistSongs.songId 
              WHERE playlistSongs.playlistId = '$playlistId'";
    
    $result = mysqli_query($con, $query);

    // ✅ Check if query failed
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }
} else {
    die("No playlist ID provided.");
}
?>

<div class="tracklistContainer">
    <ul class="tracklist">
        <?php
        // ✅ Ensure songIdArray has unique values
        $songIdArray = array_unique($playlist->getSongIds());

        if (!empty($songIdArray)) {
            // ✅ Correct SQL Query to avoid duplicates
            $playlistSongsQuery = mysqli_query($con, "SELECT DISTINCT songs.id, songs.title, songs.duration, artists.name AS artist_name 
                                                     FROM songs 
                                                     JOIN artists ON songs.artist = artists.id 
                                                     WHERE songs.id IN (" . implode(',', $songIdArray) . ")");

            $i = 1;
            while ($row = mysqli_fetch_array($playlistSongsQuery)) {
                $songId = $row['id'];
                $albumSong = new Song($con, $songId);
                $albumArtist = $albumSong->getArtist();

                // ✅ Check if song is liked
                $userId = $userLoggedIn->getId();
                $checkLikedQuery = mysqli_query($con, "SELECT * FROM liked_songs WHERE user_id='$userId' AND song_id='$songId'");
                $isLiked = mysqli_num_rows($checkLikedQuery) > 0;
                $likeButtonSrc = $isLiked ? "assets/images/icons/liked.png" : "assets/images/icons/not-liked.png";

                echo "<li class='tracklistRow'>
                        <div class='trackCount'>
                            <img class='play' src='assets/images/icons/play-white.png' 
                                 onclick='setTrack(\"" . $songId . "\", tempPlaylist, true)'>
                            <span class='trackNumber'>$i</span>
                        </div>

                        <div class='trackInfo'>
                            <span class='trackName'>" . $albumSong->getTitle() . "</span>
                            <span class='artistName'>" . $albumArtist->getName() . "</span>
                        </div>

                        <div class='trackOptions'>
                            <input type='hidden' class='songId' value='" . $songId . "'>
                            
                            <!-- ✅ Like Button -->
                            <img class='likeButton' src='$likeButtonSrc' onclick='toggleLike(" . $songId . ", this)'>

                            <img class='optionsButton' src='assets/images/icons/more.png' 
                                 onclick='showOptionsMenu(this)'>
                        </div>

                        <div class='trackDuration'>
                            <span class='duration'>" . $albumSong->getDuration() . "</span>
                        </div>
                    </li>";
                $i++;
            }
        } else {
            echo "<span class='noResults'>No songs in this playlist yet.</span>";
        }
        ?>
        <script>
            var tempSongIds = '<?php echo json_encode(array_unique($songIdArray)); ?>';
            tempPlaylist = JSON.parse(tempSongIds);
            console.log(tempPlaylist);
        </script>
    </ul>
</div>

<!-- Ensure 'More Options' Menu Works -->
<nav class="optionsMenu">
    <input type="hidden" class="songId">
    <?php echo Playlist::getPlaylistDropdown($con, $userLoggedIn->getUsername()); ?>
    <div class="item" onclick="removeFromPlaylist(this, '<?php echo $playlistId ?>')">Remove from Playlist</div>
    <div class="optionMenu item" onclick="downloadSong()">Download song</div>
</nav>

<?php include('includes/adComponent.php'); ?>

