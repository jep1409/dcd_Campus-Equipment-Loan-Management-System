<?php
include "menu.php";
include "database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = mysqli_real_escape_string($conn, $_POST['BorrowerName']);
    $email = mysqli_real_escape_string($conn, $_POST['BorrowerEmail']);
    $phone = mysqli_real_escape_string($conn, $_POST['BorrowerPhone']);
    $type  = mysqli_real_escape_string($conn, $_POST['BorrowerType']);

    $sql = "INSERT INTO BORROWER (BorrowerName, BorrowerEmail, BorrowerPhone, BorrowerType)
            VALUES ('$name', '$email', '$phone', '$type')";

    if (mysqli_query($conn, $sql)) {
        echo "Borrower added successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>