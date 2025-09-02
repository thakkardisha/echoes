<?php

include("includes/includedFiles.php");

if(isset($_GET['id'])) {
    $genreId = $_GET['id'];
} else {
    header("Location: index.php");
    exit();
}

// Fetch genre name
$genreQuery = mysqli_query($con, "SELECT name FROM genres WHERE id='$genreId'");
$genre = mysqli_fetch_assoc($genreQuery);

if (!$genre) {
    echo "<h2 class='noResults'>Genre not found.</h2>";
    exit();
}

// Fetch all artists in this genre for filtering
$artistQuery = mysqli_query($con, "SELECT DISTINCT artists.id, artists.name FROM songs 
                                 JOIN artists ON songs.artist = artists.id 
                                 WHERE songs.genre='$genreId'");
$artists = [];
while($artistRow = mysqli_fetch_assoc($artistQuery)) {
    $artists[] = $artistRow;
}
?>

<link href="assets\css\style.css" rel="stylesheet" type="text/css" />

<div class="entityInfo borderBottom">
    <div class="centerSection">
        <div class="artistInfo">
            <h1 class="artistName"><?php echo $genre['name']; ?></h1>
        </div>
    </div>
</div>

<!-- 🎵 SONGS LIST -->
<div class="tracklistContainer borderBottom">
    <h2>
        SONGS
        <img class="sortIcon" src="assets/images/icons/sort.png" onclick="toggleSortModal()">
        <img class="filterIcon" src="assets/images/icons/filter.png" onclick="toggleFilterModal()">
    </h2>
    
    <!-- Sort Modal -->
    <div id="sortModal" class="modal">
        <div class="modal-content">
            <h3>Sort By</h3>
            <img src="assets/images/icons/close.png" onclick="closeModal('sortModal')">
            <button class="button" onclick="sortSongs('new')">New to Old</button>
            <button class="button" onclick="sortSongs('old')">Old to New</button>
            <button class="button" onclick="sortSongs('mostPlayed')">Most Played</button>
        </div>
    </div>

    
    <!-- Filter Modal -->
    <div id="filterModal" class="modal">
        <div class="modal-content">
            <h3>Filter By</h3>
            <img src="assets/images/icons/close.png" onclick="closeModal('filterModal')">
            <label>Artist:</label>
            <select id="artistFilter">
                <option value="">All Artists</option>
                <?php foreach ($artists as $artist) { ?>
                    <option value="<?php echo $artist['id']; ?>"><?php echo $artist['name']; ?></option>
                <?php } ?>
            </select>
            <br/><br/><br/>
            <label>Duration:</label>
            <select id="durationFilter">
                <option value="">Any</option>
                <option value="short">Short (&lt; 3 min)</option>
                <option value="medium">Medium (3-5 min)</option>
                <option value="long">Long (&gt; 5 min)</option>
            </select>
            
            <button class="button" style="margin-top:20px" onclick="applyFilters()">Apply</button>
        </div>
    </div>
    
    <ul id="tracklist" class="tracklist">
        <?php
        $songsQuery = mysqli_query($con, "SELECT id FROM songs WHERE genre='$genreId'");
        if(mysqli_num_rows($songsQuery) == 0) {
            echo "<span class='noResults'>No songs found for this genre.</span>";
        } else {
            $songIdArray = array();
            $i = 1;

            while($row = mysqli_fetch_array($songsQuery)) {
                array_push($songIdArray, $row['id']);

                $albumSong = new Song($con, $row['id']);
                $albumArtist = $albumSong->getArtist();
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
        }
        ?>
    </ul>
</div>
<script>
    var tempSongIds = '<?php echo json_encode($songIdArray); ?>';
    tempPlaylist = JSON.parse(tempSongIds);
    console.log(tempPlaylist);
</script>

<nav class="optionsMenu">
    <input type="hidden" class="songId">
    <?php echo Playlist::getPlaylistDropdown($con, $userLoggedIn->getUsername()); ?>
    <div class="optionMenu item" onclick="downloadSong()">Download song</div>
</nav>

<?php include('includes/adComponent.php'); ?>


<script>
let genreId = '<?php echo $genreId; ?>';

function loadSongs(sort = '', artist = '', duration = '') {
    if (!sort && !artist && !duration) return; // Avoid unnecessary reload on page load
    let params = `genreId=${genreId}&sort=${sort}&artist=${artist}&duration=${duration}`;
    fetch(`includes/handlers/ajax/fetch_songs.php?${params}`)
        .then(response => response.text())
        .then(data => {
            document.getElementById("tracklist").innerHTML = data;
        });
}

function toggleSortModal() {
    document.getElementById("sortModal").classList.toggle("show");
}
function toggleFilterModal() {
    document.getElementById("filterModal").classList.toggle("show");
}

function sortSongs(order) {
    loadSongs(order);
    toggleSortModal();
}

function applyFilters() {
    let artist = document.getElementById("artistFilter").value;
    let duration = document.getElementById("durationFilter").value;
    loadSongs('', artist, duration);
    toggleFilterModal();
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = "none";
}

</script>

<style>
.modal {
    display: none;
    position: fixed;
    background: #282828;
    padding: 20px;
    border-radius: 10px;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.modal.show { display: block; }

.modal img {
    position: absolute;
    top: -1px;
    right: 6px;
    height: 15px;
    width: 15px;
    cursor: pointer;
}

.modal-content {
    position: relative; 
    padding-right: 30px;
}

#filterModal select {
    width: 100%;
    padding: 8px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: #181818;
    cursor: pointer;
}

.sortIcon, .filterIcon {
    height : 20px;
    width: 20px;
    float : right;
    padding-right: 15px;
}
</style>
