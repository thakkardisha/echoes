<?php
include "includes/config.php";

$table = $_GET['table'];
$id = $_GET['id'];

// Fetch existing data
$result = mysqli_query($con, "SELECT * FROM $table WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $updates = [];
    foreach ($_POST as $column => $value) {
        $updates[] = "$column='$value'";
    }
    $updatesList = implode(", ", $updates);

    $query = "UPDATE $table SET $updatesList WHERE id='$id'";
    mysqli_query($con, $query);

    header("Location: crud.php?table=$table");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Record</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container" style="background: url('assets/images/bg.jpg'); background-size: cover; background-position: center;">
    <h2 class="mt-4" style="color:white">Edit Record in <b><?= ucfirst($table) ?></b></h2><br/>

    <form method="post">
        <?php foreach ($row as $column => $value) { ?>
            <div class="mb-3">
                <label class="form-label" style="color:white"><?= $column ?></label>
                <input type="text" class="form-control" name="<?= $column ?>" value="<?= $value ?>">
            </div>
        <?php } ?>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</body>
</html>
