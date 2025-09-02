<?php
include "includes/config.php";

$table = $_GET['table'];
$id = $_GET['id'];

$query = "DELETE FROM $table WHERE id='$id'";
mysqli_query($con, $query);

header("Location: crud.php?table=$table");
exit();
?>
