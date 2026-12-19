<?php
include "menu.php";
include "database.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No ID provided.");
}

$id = intval($_GET['id']);
$sql = "DELETE FROM BORROWER WHERE BorrowerID = $id";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error executing query: " . mysqli_error($conn));
}

if (mysqli_affected_rows($conn) > 0) {
    echo "Successfully deleted BorrowerID: $id";
} else {
    echo "Error: BorrowerID $id not found (or blocked by foreign key constraint).";
}

mysqli_close($conn);
?>