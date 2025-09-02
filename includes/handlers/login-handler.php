<?php
if(isset($_POST['loginButton'])) {
	//Login button was pressed
	$username = $_POST['loginUsername'];
	$password = $_POST['loginPassword'];

    // Check if admin is logging in
	if($username == 'admin' && $password == 'admin') {
		header("Location: crud.php");
		exit();
	}

	// Normal user login
	$result = $account->login($username, $password);

	if($result == true) {
		$_SESSION['userLoggedIn'] = $username;
		header("Location: index.php");
		exit();
	}
}
?>
