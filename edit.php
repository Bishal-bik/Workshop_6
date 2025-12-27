<?php
include 'db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);
$student = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("UPDATE students SET name=:name, email=:email, course=:course WHERE id=:id");
    $stmt->execute([
        ':name' => $_POST['name'],
        ':email' => $_POST['email'],
        ':course' => $_POST['course'],
        ':id' => $id
    ]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body>
    <h2>Edit Student</h2>
    <form method="post">
        Name: <input type="text" name="name" value="<?= $student['name'] ?>"><br>
        Email: <input type="text" name="email" value="<?= $student['email'] ?>"><br>
        Course: <input type="text" name="course" value="<?= $student['course'] ?>"><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>