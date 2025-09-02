<?php
include("includes/includedFiles.php");


if(isset($_GET['term'])) {
	$term = urldecode($_GET['term']);
}
else {
	$term = "";
}
?>
<link href="assets\css\register.css" rel="stylesheet" type="text/css" />

<div class="searchContainer">

	<h4>Search for an artist, album or song</h4>
	<input type="text" class="searchInput" value="<?php echo $term; ?>" placeholder="Type here" onfocus="this.value = this.value">

	<div id="suggestions"></div> <!-- Suggestions container -->
</div>

<script>

$(".searchInput").focus();

$(document).ready(function () {
    // Trigger search only on Enter key press
    $(".searchInput").keypress(function (event) {
        if (event.which === 13) { // 13 is the Enter key code
            var val = $(".searchInput").val().trim();
            if (val !== "") {
                openPage("search.php?term=" + encodeURIComponent(val));
            }
        }
    });

    // Fetch search suggestions dynamically while typing (but do NOT search automatically)
    $(".searchInput").on("keyup", function () {
        var searchTerm = $(this).val();

        if (searchTerm.length > 0) {
            $.ajax({
                url: "includes/handlers/ajax/search_suggestions.php",
                method: "GET",
                data: { term: searchTerm },
                dataType: "json",
                success: function (data) {
                    var suggestionHTML = "<ul class='suggestionList'>";
                    if (data.length > 0) {
                        data.forEach(function (item) {
                            suggestionHTML += "<li class='suggestionItem' data-name='" + item.name + "'>" + item.type + ": " + item.name + "</li>";
                        });
                    } else {
                        suggestionHTML = "<p class='noResults'>No matches found</p>";
                    }
                    suggestionHTML += "</ul>";
                    $("#suggestions").html(suggestionHTML);
                }
            });
        } else {
            $("#suggestions").html(""); // Clear suggestions if input is empty
        }
    });

    // When user clicks on a suggestion, fill input field but do NOT search automatically
    $(document).on("click", ".suggestionItem", function () {
    var selectedText = $(this).data("name");
    $(".searchInput").val(selectedText);
    $("#suggestions").html(""); // Hide suggestions

    // Trigger search immediately
    openPage("search.php?term=" + encodeURIComponent(selectedText));
});

});


</script>

<?php if($term == "") exit(); ?>

<div id="songsSection" class="tracklistContainer borderBottom">
	<h2>SONGS</h2>
	<ul class="tracklist">
    <?php
    $songsQuery = mysqli_query($con, "SELECT id FROM songs WHERE title LIKE '$term%' LIMIT 10");

    if (mysqli_num_rows($songsQuery) == 0) {
        echo "<span class='noResults'>No songs found matching " . $term . "</span>";
    } else {
        $songIdArray = array();
        $i = 1;
        while ($row = mysqli_fetch_array($songsQuery)) {
            if ($i > 15) break;

            array_push($songIdArray, $row['id']);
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
    }
    ?>
</ul>

</div>

<div id="artistsSection" class="artistsContainer borderBottom">
	<h2>ARTISTS</h2>
	<?php
	$artistsQuery = mysqli_query($con, "SELECT id FROM artists WHERE name LIKE '$term%' LIMIT 10");

	if(mysqli_num_rows($artistsQuery) == 0) {
		echo "<span class='noResults'>No artists found matching " . $term . "</span>";
	} else {
		while($row = mysqli_fetch_array($artistsQuery)) {
			$artistFound = new Artist($con, $row['id']);
			echo "<div class='searchResultRow'>
					<div class='artistName'>
						<span role='link' tabindex='0' onclick='openPage(\"artist.php?id=" . $artistFound->getId() . "\")'>" . $artistFound->getName() . "</span>
					</div>
				</div>";
		}
	}
	?>
</div>

<div id="albumsSection" class="gridViewContainer">
	<h2>ALBUMS</h2>
	<?php
	$albumQuery = mysqli_query($con, "SELECT * FROM albums WHERE title LIKE '$term%' LIMIT 10");

	if(mysqli_num_rows($albumQuery) == 0) {
		echo "<span class='noResults'>No albums found matching " . $term . "</span>";
	} else {
		while($row = mysqli_fetch_array($albumQuery)) {
			echo "<div class='gridViewItem'>
					<span role='link' tabindex='0' onclick='openPage(\"album.php?id=" . $row['id'] . "\")'>
						<img src='" . $row['artworkPath'] . "'>
						<div class='gridViewInfo'>" . $row['title'] . "</div>
					</span>
				</div>";
		}
	}
	?>
</div>

<div id="genresSection" class="genresContainer borderBottom">
    <h2>GENRES</h2>
    <?php
    $genresQuery = mysqli_query($con, "SELECT id, name FROM genres WHERE name LIKE '$term%' LIMIT 10");

    if(mysqli_num_rows($genresQuery) == 0) {
        echo "<span class='noResults'>No genres found matching " . $term . "</span>";
    } else {
        while($row = mysqli_fetch_array($genresQuery)) {
            echo "<div class='searchResultRow'>
                    <div class='genreName'>
                        <span role='link' tabindex='0' onclick='openPage(\"genre.php?id=" . $row['id'] . "\")'>" . $row['name'] . "</span>
                    </div>
                </div>";
        }
    }
    ?>
</div>


<script>
$(document).ready(function() {
    $(".noResults").each(function() {
        var parentSection = $(this).closest("div"); // Get the parent div
        parentSection.hide(); // Hide the entire section if "No results" is found
    });
});
</script>


<nav class="optionsMenu">
	

	<input type="hidden" class="songId">
	<?php echo Playlist::getPlaylistDropdown($con, $userLoggedIn->getUsername()); ?>
	<div class="optionMenu item" onclick="downloadSong()">Download song</div>
</nav>

<?php include('includes\adComponent.php'); ?>


