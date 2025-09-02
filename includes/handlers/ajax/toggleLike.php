<?php
include("../../../includes/config.php");

if(isset($_POST['songId']) && isset($_SESSION['userLoggedIn'])) {
    $songId = $_POST['songId'];
    $userId = $_SESSION['userLoggedIn'];

    // Get user ID
    $userQuery = mysqli_query($con, "SELECT id FROM users WHERE username='$userId'");
    $userRow = mysqli_fetch_array($userQuery);
    $userId = $userRow['id'];

    // Check if song is already liked
    $checkQuery = mysqli_query($con, "SELECT * FROM liked_songs WHERE user_id='$userId' AND song_id='$songId'");
    if(mysqli_num_rows($checkQuery) > 0) {
        // If liked, remove from liked_songs
        mysqli_query($con, "DELETE FROM liked_songs WHERE user_id='$userId' AND song_id='$songId'");
        echo "unliked";
    } else {
        // If not liked, insert into liked_songs
        mysqli_query($con, "INSERT INTO liked_songs (user_id, song_id) VALUES ('$userId', '$songId')");
        echo "liked";
    }
} else {
    echo "error";
}
?>
