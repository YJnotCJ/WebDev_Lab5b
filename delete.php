<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('DELETE FROM students WHERE matric = ?');
    $stmt->bind_param('s', $_POST['matric']);
    $stmt->execute();
    $stmt->close();

    header('Location: index.php');
    exit;
}
?>
<h2>Delete Student</h2>
<form method="post" onsubmit="return confirm('Delete this student?')">
    Matric: <input name="matric" maxlength="10" required><br>
    <button type="submit">Delete</button>
</form>
<a href="index.php">Cancel</a>
