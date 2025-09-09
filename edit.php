<?php
require_once "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: dashboard.php");
    exit();
}

// Fetch existing student
$stmt = $pdo->prepare("SELECT * FROM students WHERE id_number = :id");
$stmt->execute([':id' => $id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    header("Location: dashboard.php");
    exit();
}

// Update student
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_id = $_POST['id_number'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    // Update with new ID
    $stmt = $pdo->prepare("
        UPDATE students 
        SET id_number = :new_id, name = :name, email = :email, course = :course 
        WHERE id_number = :old_id
    ");
    $stmt->execute([
        ':new_id' => $new_id,
        ':name' => $name,
        ':email' => $email,
        ':course' => $course,
        ':old_id' => $id
    ]);

    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Edit Student</h2>
    <form method="POST">
        <input type="text" name="id_number" value="<?= htmlspecialchars($student['id_number']) ?>" required>
        <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
        <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
        <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required>
        <button type="submit">Update</button>
        <a href="dashboard.php" class="register-btn">Cancel</a>
    </form>
</div>
</body>
</html>
