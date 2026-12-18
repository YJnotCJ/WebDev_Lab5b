<?php
require 'db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
        'INSERT INTO students (matric, name, programme) VALUES (?, ?, ?)'
    );
    $stmt->bind_param('sss', $_POST['matric'], $_POST['name'], $_POST['programme']);
    if ($stmt->execute()) {
        $message = 'Student added successfully!';
    } else {
        $message = 'Error: ' . htmlspecialchars($stmt->error);
    }
    $stmt->close();
}
?>
<h2>Add Student</h2>
<?php if ($message !== '') { ?><p><?= $message ?></p><?php } ?>
<form method="post">
    Matric: <input name="matric" maxlength="10" required><br>
    Name: <input name="name" maxlength="100" required><br>
    Programme: <input name="programme" maxlength="30" required><br>
    <button type="submit">Add Student</button>
</form>
<a href="index.php">Back to Student List</a>
