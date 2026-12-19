<?php include "menu.php"; ?>
<h2>Add Borrower</h2>
<form action="insert_data.php" method="post">
    Name: <input type="text" name="BorrowerName" required><br><br>
    Email: <input type="email" name="BorrowerEmail" required><br><br>
    Phone: <input type="text" name="BorrowerPhone" required><br><br>
    Type:
    <select name="BorrowerType">
        <option value="Student">Student</option>
        <option value="Staff">Staff</option>
    </select><br><br>
    <input type="submit" value="Insert">
</form>