<script>
let adVideos = [
    "assets/ads/ad1.mp4",
    "assets/ads/ad2.mp4",
    "assets/ads/ad3.mp4"
];

let adIndex = 0; // To track which ad to play next

function showAd() {
    let adVideo = document.getElementById("adVideo");

    // Disable scrolling
    $("body").css("overflow", "hidden");

    // Show the dark background overlay
    $("#adOverlay").fadeIn();
    
    // Set and play the ad
    adVideo.src = adVideos[adIndex];
    $("#adContainer").fadeIn();
    $("#skipAdBtn").hide(); // Hide skip button initially

    adVideo.play();

    setTimeout(function () {
        $("#skipAdBtn").fadeIn(); // Show skip button after 5 seconds
    }, 5000);

    // When ad ends, hide ad and restore background
    adVideo.onended = function () {
        closeAd();
    };

    // Move to the next ad
    adIndex = (adIndex + 1) % adVideos.length;
}

function closeAd() {
    let adVideo = document.getElementById("adVideo");

    $("#adContainer").fadeOut();
    $("#adOverlay").fadeOut(); // Hide the dim overlay
    adVideo.pause();
    adVideo.currentTime = 0;

    // Re-enable scrolling
    $("body").css("overflow", "auto");

    // Play next song after ad
    var trackToPlay = shuffle ? shufflePlaylist[currentIndex] : currentPlaylist[currentIndex];
    setTrack(trackToPlay, currentPlaylist, true);
}
</script>
<html>
<div id="adContainer">
		<video id="adVideo" width="100%" height="100%" src="assets\ads\ad1.mp4"></video>
		<button id="skipAdBtn" onclick="closeAd()">Skip Ad</button>
	</div>
	<div id="adOverlay"></div>
</html>