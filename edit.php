<link rel="stylesheet" href="style.css">

<?php
require 'db.php';

if (!isset($_GET['id'])) {
    die("Student ID not provided.");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}
?>

<h2>Edit Student</h2>

<form method="POST">
    Name:
    <input type="text" name="name" value="<?php echo $student['name']; ?>"><br><br>

    Email:
    <input type="email" name="email" value="<?php echo $student['email']; ?>"><br><br>

    Course:
    <input type="text" name="course" value="<?php echo $student['course']; ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $sql = "UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['course'],
        $id
    ]);

    header("Location: index.php");
    exit();
}
?>
