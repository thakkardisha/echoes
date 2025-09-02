<?php 
include("includes/includedFiles.php");
?>
<html>
<script src="assets/js/script.js"></script>
<h1 class="pageHeadingBig">Discover Various Albums</h1>

<div class="gridViewContainer">

	<?php
		$albumQuery = mysqli_query($con, "SELECT * FROM albums ORDER BY RAND() LIMIT 10");

		while($row = mysqli_fetch_array($albumQuery)) {
			echo "<div class='gridViewItem'>
					<span role='link' tabindex='0' onclick='openPage(\"album.php?id=" . $row['id'] . "\")'>
						<img src='" . $row['artworkPath'] . "'>

						<div class='gridViewInfo'>" . $row['title'] . "</div>
					</span>
				</div>";
		}
	?>

	<h1 class="pageHeadingBig">Top Artists</h1>
	<?php
		$artistQuery = mysqli_query($con, "SELECT * FROM artists WHERE id IN (2, 1);");

		while($row = mysqli_fetch_array($artistQuery)) {
			echo "<div class='gridViewItem'>
					<span role='link' tabindex='0' onclick='openPage(\"artist.php?id=" . $row['id'] . "\")'>
						<img src='" . $row['artistImg'] . "'>

						<div class='gridViewInfo'>" . $row['name'] . "</div>
					</span>
				</div>";
		}
	?>

	
<h1 class="pageHeadingBig">New Releases</h1>

<div class="tracklistContainer">
    <ul class="tracklist">

        <?php
        // Fetch latest 3 songs
        $newSongsQuery = mysqli_query($con, "SELECT * FROM songs ORDER BY id DESC LIMIT 3");

        $i = 1;
        $songIdArray = [];

        while ($row = mysqli_fetch_array($newSongsQuery)) {
            $songIdArray[] = $row['id']; // Store song IDs for playlist

            $albumSong = new Song($con, $row['id']);
            $albumArtist = $albumSong->getArtist();

            // Check if the song is already liked
            $userId = $userLoggedIn->getId();
            $checkLikedQuery = mysqli_query($con, "SELECT * FROM liked_songs WHERE user_id='$userId' AND song_id='" . $row['id'] . "'");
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
                        <input type='hidden' class='songId' value='" . $albumSong->getId() . "'>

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
</div>
</html>
