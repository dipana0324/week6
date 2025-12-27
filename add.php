 <link rel="stylesheet" href="style.css">

 <?php require 'db.php'; ?>

<h2>Add Student</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Course: <input type="text" name="course" required><br><br>
    <button type="submit" name="add_student">Add Student</button>
</form>

<?php
if (isset($_POST['add_student'])) {
    $sql = "INSERT INTO students (name, email, course) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['course']
    ]);
    echo "Student added successfully";
}
?>
