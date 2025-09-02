<?php
include "includes/config.php";

// Get all tables in the database
$tables = [];
$tableResult = mysqli_query($con, "SHOW TABLES");
while ($row = mysqli_fetch_array($tableResult)) {
    $tables[] = $row[0];
}

// Get selected table (default: first table)
$table = isset($_GET['table']) ? $_GET['table'] : $tables[0];

// Fetch columns
$columns = [];
$result = mysqli_query($con, "SHOW COLUMNS FROM $table");
while ($row = mysqli_fetch_assoc($result)) {
    $columns[] = $row['Field'];
}

// Fetch records
$query = "SELECT * FROM $table";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container" style="background: url('assets/images/bg.jpg'); background-size: cover; background-position: center;">
    <h2 class="mt-4" style="color: white">Admin Panel - Manage Tables</h2><br/>

    <!-- Dropdown to select table -->
    <form method="GET" class="mb-3">
        <label for="table" style="color: white">Select Table:</label>
        <select name="table" id="table" class="form-select" onchange="this.form.submit()">
            <?php foreach ($tables as $tbl) { ?>
                <option value="<?= $tbl ?>" <?= $tbl == $table ? 'selected' : '' ?>><?= ucfirst($tbl) ?></option>
            <?php } ?>
        </select>
    </form>

    <a href="add.php?table=<?= $table ?>" class="btn btn-success my-3">Add New Record</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <?php foreach ($columns as $column) { echo "<th>$column</th>"; } ?>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <?php foreach ($columns as $column) { echo "<td>{$row[$column]}</td>"; } ?>
                    <td>
                        <a href="edit.php?table=<?= $table ?>&id=<?= $row[$columns[0]] ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="delete.php?table=<?= $table ?>&id=<?= $row[$columns[0]] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
