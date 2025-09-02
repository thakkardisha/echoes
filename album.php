<?php include("includes/includedFiles.php");


if(isset($_GET['id'])) {
	$albumId = $_GET['id'];
}
else {
	header("Location: index.php");
}

$album = new Album($con, $albumId);
$artist = $album->getArtist();
?>

<div class="entityInfo">

	<div class="leftSection">
		<img src="<?php echo $album->getArtworkPath(); ?>">
	</div>

	<div class="rightSection">
		<h2><?php echo $album->getTitle(); ?></h2>
		<p>By <?php echo $artist->getName(); ?></p>
		<p><?php echo $album->getNumberOfSongs(); ?> songs</p>

	</div>

</div>


<div class="tracklistContainer">
    <ul class="tracklist">
        
        <?php
        $songIdArray = $album->getSongIds();
        $i = 1;

        foreach($songIdArray as $songId) {
            $albumSong = new Song($con, $songId);
            $albumArtist = $albumSong->getArtist();

            // Check if the song is already liked
            $userId = $userLoggedIn->getId();
            $checkLikedQuery = mysqli_query($con, "SELECT * FROM liked_songs WHERE user_id='$userId' AND song_id='$songId'");
            $isLiked = mysqli_num_rows($checkLikedQuery) > 0;

            // Set the like button image based on whether the song is liked
            $likeButtonSrc = $isLiked ? "assets/images/icons/liked.png" : "assets/images/icons/not-liked.png";

            echo "<li class='tracklistRow'>
                    <div class='trackCount'>
                        <img class='play' src='assets/images/icons/play-white.png' onclick='setTrack(\"" . $albumSong->getId() . "\", tempPlaylist, true)'>
                        <span class='trackNumber'>$i</span>
                    </div>

                    <div class='trackInfo'>
                        <span class='trackName'>" . $albumSong->getTitle() . "</span>
                        <span class='artistName'>" . $albumArtist->getName() . "</span>
                    </div>

                    <div class='trackOptions'>
                        <input type='hidden' class='songId' value='". $albumSong->getId() . "'>

                        <!-- Like Button -->
                        <img class='likeButton' src='$likeButtonSrc' onclick='toggleLike(" . $albumSong->getId() . ", this)'>

                        <img class='optionsButton' src='assets/images/icons/more.png' onclick='showOptionsMenu(this)'>
                    </div>

                    <div class='trackDuration'>
                        <span class='duration'>" . $albumSong->getDuration() . "</span>
                    </div>
                </li>";

            $i++;
        }
        ?>

        <script>
            var tempSongIds = '<?php echo json_encode($songIdArray); ?>';        
            tempPlaylist = JSON.parse(tempSongIds);
            console.log(tempPlaylist);
        </script>

    </ul>
</div>

<nav class="optionsMenu">
    <input type="hidden" class="songId">
    <?php echo Playlist::getPlaylistDropdown($con, $userLoggedIn->getUsername()); ?>
	
    <div class="optionMenu item" onclick="downloadSong()">Download song</div>
</nav>

<?php include('includes/adComponent.php'); ?>