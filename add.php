<?php
include "includes\config.php";

$table = $_GET['table'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $columns = array_keys($_POST);
    $values = array_values($_POST);

    $columnsList = implode(", ", $columns);
    $valuesList = "'" . implode("', '", $values) . "'";

    $query = "INSERT INTO $table ($columnsList) VALUES ($valuesList)";
    mysqli_query($con, $query);

    header("Location: crud.php?table=$table");
    exit();
}

// Fetch table columns
$columns = [];
$result = mysqli_query($con, "SHOW COLUMNS FROM $table");
while ($row = mysqli_fetch_assoc($result)) {
    $columns[] = $row['Field'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add New Record</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container" style="background: url('assets/images/bg.jpg'); background-size: cover; background-position: center;">
    <h2 class="mt-4" style="color:white">Add New Record in <b><?= ucfirst($table) ?></b></h2><br/>

    <form method="post">
        <?php foreach ($columns as $column) { ?>
            <div class="mb-3">
                <label class="form-label" style="color:white"><?= $column ?></label>
                <input type="text" class="form-control" name="<?= $column ?>">
            </div>
        <?php } ?>
        <button type="submit" class="btn btn-success">Save</button>
    </form>
</body>
</html>
