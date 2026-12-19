<?php
include "menu.php";
include "database.php";

if (isset($_POST['Update'])) {
    $id    = intval($_POST['BorrowerID']);
    $name  = mysqli_real_escape_string($conn, $_POST['BorrowerName']);
    $email = mysqli_real_escape_string($conn, $_POST['BorrowerEmail']);
    $phone = mysqli_real_escape_string($conn, $_POST['BorrowerPhone']);
    $type  = mysqli_real_escape_string($conn, $_POST['BorrowerType']);

    $sql = "UPDATE BORROWER
            SET BorrowerName = '$name',
                BorrowerEmail = '$email',
                BorrowerPhone = '$phone',
                BorrowerType = '$type'
            WHERE BorrowerID = $id";

    if (mysqli_query($conn, $sql)) {
        echo "Borrower updated successfully.<br>";
        include "list.php";
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No BorrowerID provided.");
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM BORROWER WHERE BorrowerID = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Error: Borrower not found.");
}
?>
<h2>Update Borrower</h2>
<form action="update.php" method="post">
    <input type="hidden" name="BorrowerID" value="<?php echo intval($row['BorrowerID']); ?>">
    Name: <input type="text" name="BorrowerName" value="<?php echo htmlspecialchars($row['BorrowerName']); ?>" required><br><br>
    Email: <input type="email" name="BorrowerEmail" value="<?php echo htmlspecialchars($row['BorrowerEmail']); ?>" required><br><br>
    Phone: <input type="text" name="BorrowerPhone" value="<?php echo htmlspecialchars($row['BorrowerPhone']); ?>" required><br><br>
    Type:
    <select name="BorrowerType">
        <option value="Student" <?php if ($row['BorrowerType'] === 'Student') echo 'selected'; ?>>Student</option>
        <option value="Staff" <?php if ($row['BorrowerType'] === 'Staff') echo 'selected'; ?>>Staff</option>
    </select><br><br>
    <input type="submit" name="Update" value="Update">
</form>
<?php mysqli_close($conn); ?>