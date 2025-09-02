var currentPlaylist = [];
var shufflePlaylist = [];
var tempPlaylist = [];
var audioElement;
var mouseDown = false;
var currentIndex = 0;
var repeat = false;
var shuffle = false;
var userLoggedIn;
var timer;


$(document).click(function(click) {
	var target = $(click.target);

	if(!target.hasClass("item") && !target.hasClass("optionsButton")) {
		hideOptionsMenu(); //code written below 
	}
});

$(window).scroll(function() {
	hideOptionsMenu();
});

$(document).on("change", "select.playlist", function() {
	var select = $(this);
	var playlistId = select.val();
	var songId = select.prev(".songId").val();

	$.post("includes/handlers/ajax/addToPlaylist.php", {playlistId: playlistId, songId: songId})
	.done(function(error) {
		if(error != "") {
				alert(error);
				return;
			}
		hideOptionsMenu();
		select.val("");
	});

});

function updateEmail(emailClass) {
	var emailValue = $("." + emailClass).val();

	$.post("includes/handlers/ajax/updateEmail.php", { email: emailValue, username: userLoggedIn})
	.done(function(response) {
		$("." + emailClass).nextAll(".message").text(response);
	});
}

function updatePassword(oldPasswordClass, newPasswordClass1, newPasswordClass2) {
	var oldPassword = $("." + oldPasswordClass).val();
	var newPassword1 = $("." + newPasswordClass1).val();
	var newPassword2 = $("." + newPasswordClass2).val();

	$.post("includes/handlers/ajax/updatePassword.php", 
		{ oldPassword: oldPassword, 
		  newPassword1: newPassword1,
		  newPassword2: newPassword2,
		  username: userLoggedIn })
	.done(function(response) {
		$("." + oldPasswordClass).nextAll(".message").text(response);
	});
}

function logout() {
	$.post("includes/handlers/ajax/logout.php", function() {
		location.reload();
	})
}

function openPage(url) {
	if(timer != null) {
		clearTimeout(timer);
	}

	if(url.indexOf("?") == -1) {
		url = url + "?";
	}
	var encodedUrl = encodeURI(url + "&userLoggedIn=" + userLoggedIn);
	console.log(encodedUrl);
	$("#mainContent").load(encodedUrl);
	$("body").scrollTop(0);
	history.pushState(null, null, url);
}

function removeFromPlaylist(button, playlistId) {
	
	var songId = $(button).prevAll(".songId").val();

	$.post("includes/handlers/ajax/removeFromPlaylist.php", {playlistId: playlistId, songId: songId}) //$.post(url, data) :  jQuery function used to send a POST request to the server.
		.done(function(error) {

			if(error != "") {
				alert(error);
				return;
			}
			//DONE IS THE PREFERRED WAY TO EXECUTE AJAX CALLS
			//Do something when ajax returns
			openPage("playlist.php?id=" + playlistId);
		});


}

function createPlaylist() {
	console.log(userLoggedIn);
	var popup = prompt("Please enter the name of the playlist");
	if(popup != null) {

		$.post("includes/handlers/ajax/createPlaylist.php", {name: popup, username: userLoggedIn})
		.done(function(error) {

			if(error != "") {
				alert(error);
				return;
			}
			//DONE IS THE PREFERRED WAY TO EXECUTE AJAX CALLS
			//Do something when ajax returns
			openPage("yourMusic.php");
		});

	}



}

function deletePlaylist(playlistId) {

	var prompt = confirm("Are you sure you want to delete this playlist?");
	if(prompt) {
		$.post("includes/handlers/ajax/deletePlaylist.php", {playlistId: playlistId})
		.done(function(error) {

			if(error != "") {
				alert(error);
				return;
			}
			//DONE IS THE PREFERRED WAY TO EXECUTE AJAX CALLS
			//Do something when ajax returns
			openPage("yourMusic.php");
		});
	}


}
function hideOptionsMenu() {
	var menu = $(".optionsMenu");
	if(menu.css("display") != "none") {
		menu.css("display", "none");
	}
}
function showOptionsMenu(button) {
	var songId = $(button).prevAll(".songId").val();
	var menu = $(".optionsMenu");
	var menuWidth = menu.width;
	menu.find(".songId").val(songId);

	var scrollTop = $(window).scrollTop(); //Distance from top of the window to top of the document
	var elementOffset = $(button).offset().top; //Distance from top of the document
	var top = elementOffset - scrollTop; //Calculation new position of the options menu

	var left = $(button).position().left;

	menu.css({ "top": top + "px", "left": left + "px", "display": "inline" });
}
function formatTime(seconds) {
	var time = Math.round(seconds);  //7.64 becomes 8
	var minutes = Math.floor(time / 60); //calculates how many full minutes are there. if there's 2:05 mins, then return 2.
	var seconds = time - (minutes * 60); //calculates the remaining seconds after removing the full minutes. i.e return 5 for 2:05 mins.

	var extraZero = (seconds < 10) ? "0" : "";
	return minutes + ":" + extraZero + seconds;

}

function updateTimeProgressBar(audio) {
	$(".progressTime.current").text(formatTime(audio.currentTime));
	$(".progressTime.remaining").text(formatTime(audio.duration - audio.currentTime));


	var progress = audio.currentTime / audio.duration * 100;
	$(".playbackBar .progress").css("width", progress + "%");
}

function updateVolumeProgressBar(audio) {

	var volume = audio.volume * 100;
	$(".volumeBar .progress").css("width", volume + "%");

}

function playFirstSong() {
	setTrack(tempPlaylist[0], tempPlaylist, true);
}


function Audio() {


	this.currentlyPlaying;
	this.audio = document.createElement('audio');

	this.audio.addEventListener("ended", function() {
		nextSong();
	});	

	this.audio.addEventListener("canplay", function() {
		var duration = formatTime(this.duration);
		$(".progressTime.remaining").text(duration);

	});

	this.audio.addEventListener("timeupdate", function() {
		if(this.duration) {
			updateTimeProgressBar(this);
		}	
	});

	this.audio.addEventListener("volumechange", function() {
		updateVolumeProgressBar(this);
	})

	this.setTrack = function(track) {
		this.currentlyPlaying = track;
		this.audio.src = track.path;
	}

	this.play = function() {
		this.audio.play();
	}

	this.pause = function() {
		this.audio.pause();
	}

	this.setTime = function(seconds) {
		this.audio.currentTime = seconds;
	}


}

/* for liking and disliking of the songs */
function toggleLike(songId, element) {
    console.log("Click registered for Song ID:", songId);

    $.post("includes/handlers/ajax/toggleLike.php", { songId: songId }, function(data) {
        console.log("Server Response:", data);
        
        if (data === "liked") {
            console.log("Changing to liked.png");
            element.src = "assets/images/icons/liked.png"; 
        } else if (data === "unliked") {
            console.log("Changing to not-liked.png");
            element.src = "assets/images/icons/not-liked.png"; 
        } else {
            console.log("Unexpected response:", data);
        }
    }).fail(function(xhr, status, error) {
        console.error("AJAX Error:", error);
    });
}

/* for downloading songs */

function downloadSong() {
    let songId = $(".optionsMenu .songId").val(); // Get selected song ID

    if (!songId) {
        alert("Error: No song selected for download.");
        return;
    }

    // Create a hidden link to trigger download
    let link = document.createElement("a");
    link.href = "download.php?songId=" + songId; // Call PHP script
    link.download = "song.mp3"; // Set filename
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

