<?php
include "menu.php";
include "database.php";

$sql = "SELECT BorrowerID, BorrowerName, BorrowerEmail, BorrowerPhone, BorrowerType FROM BORROWER";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

echo "<h2>Borrowers</h2>";
while ($row = mysqli_fetch_assoc($result)) {
    $id = intval($row['BorrowerID']);
    echo $id . " - " . htmlspecialchars($row['BorrowerName']) . " (" . htmlspecialchars($row['BorrowerType']) . ")";
    echo " | <a href='update.php?id=" . $id . "'>Update</a>";
    echo " | <a href='delete.php?id=" . $id . "'>Delete</a>";
    echo "<br>";
}

mysqli_close($conn);
?>