<?php
include("../../config.php");
include("../classes/User.php");

if (!isset($_POST['username'])) {
    echo json_encode(["error" => "No username provided"]);
    exit();
}

$user = new User($con, $_POST['username']);
echo json_encode(["isSubscribed" => $user->isSubscribed()]);
?>
