<?php
include("connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ref_id = $_POST['ref_id'];
    $name = $_POST['name'];
    $assignment = $_POST['assignment'];
    $attend = $_POST['attend'];
    $works = $_POST['works'];
    $final = $_POST['final'];
    $total = $assignment + $attend + $works + $final;

    $stmt = $con->prepare("INSERT INTO grades (ref_id, name, assignment, attend, works, final, total) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiiiii", $ref_id, $name, $assignment, $attend, $works, $final, $total);

    if ($stmt->execute()) {
        header("Location: Grade.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Add New Student</h2>
    <form method="post">
        <input type="text" name="ref_id" placeholder="Ref ID" required><br>
        <input type="text" name="name" placeholder="Name" required><br>
        <input type="number" name="assignment" placeholder="Assignment Marks" required><br>
        <input type="number" name="attend" placeholder="Attendance Marks" required><br>
        <input type="number" name="works" placeholder="Works Marks" required><br>
        <input type="number" name="final" placeholder="Final Marks" required><br>
        <button type="submit">Add Student</button>
    </form>
    <a href="Grade.php" class="inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
    ⬅️ Back to Grades
</a>
</div>
</body>
</html>
