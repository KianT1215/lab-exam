<?php
require_once "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Add student
if (isset($_POST['create'])) {
    $id_number = $_POST['id_number'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $stmt = $pdo->prepare("INSERT INTO students (id_number, name, email, course) VALUES (:id_number, :name, :email, :course)");
    $stmt->execute([
        ':id_number' => $id_number,
        ':name' => $name,
        ':email' => $email,
        ':course' => $course
    ]);
}

// Delete student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM students WHERE id_number = :id");
    $stmt->execute([':id' => $id]);
}

// Fetch students
$students = $pdo->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h2>Welcome, <?php echo $_SESSION['admin']; ?>!</h2>
    <a href="logout.php" style="color:white;">Logout</a>
</header>

<div class="container">
    <h3>Add Student</h3>
    <form method="POST" class="add-student-form">
        <input type="text" name="id_number" placeholder="ID Number" required>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="course" placeholder="Course" required>
        <button type="submit" name="create">Add Student</button>
    </form>

    <!-- Student Records Table -->
    <h3>Student Records</h3>
    <table class="student-records">
        <tr>
            <th>ID Number</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Action</th>
        </tr>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?= $s['id_number'] ?></td>
            <td><?= $s['name'] ?></td>
            <td><?= $s['email'] ?></td>
            <td><?= $s['course'] ?></td>
            <td>
                <a href="edit.php?id=<?= $s['id_number'] ?>">Edit</a> |
                <a href="dashboard.php?delete=<?= $s['id_number'] ?>" onclick="return confirm('Delete this student?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
