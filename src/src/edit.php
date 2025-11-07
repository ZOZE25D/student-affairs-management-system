<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("connection.php");

$student = null;  
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['search_name'])) {
  
        $search_name = trim($_POST['search_name']);

        if ($search_name != '') {
            $stmt = $con->prepare("SELECT * FROM grades WHERE name LIKE  ?");
            $likeName = "%" . $search_name . "%";
            $stmt->bind_param("s", $likeName);
            $stmt->execute();
            $result = $stmt->get_result();
            $student = $result->fetch_assoc();

            if (!$student) {
                $error = "No student found with that name.";
            }
        } else {
            $error = "Please enter a student name.";
        }
    } elseif (isset($_POST['ref_id'])) {
        
        $id         = (int)$_POST['id'];
        $ref_id     = $_POST['ref_id'];
        $name       = $_POST['name'];
        $assignment = (int)$_POST['assignment'];
        $attend     = (int)$_POST['attend'];
        $works      = (int)$_POST['works'];
        $final      = (int)$_POST['final'];
        $total      = $assignment + $attend + $works + $final;

        $stmt = $con->prepare("UPDATE grades SET ref_id=?, name=?, assignment=?, attend=?, works=?, final=?, total=? WHERE id=?");
        $stmt->bind_param("ssiiiiii", $ref_id, $name, $assignment, $attend, $works, $final, $total, $id);

        if ($stmt->execute()) {
            header("Location: Grade.php?success=updated");
            exit();
        } else {
            $error = "Error updating student: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Student</h2>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <?php if (!$student): ?>
        <!-- فورم البحث عن الطالب -->
        <form method="post">
            <input type="text" name="search_name" placeholder="Enter Student Name" required>
            <button type="submit">Search</button>
        </form>
        <a href="Grade.php">⬅️ Back to Grades</a>

    <?php else: ?>
        <!-- فورم تعديل بيانات الطالب -->
        <form method="post">
            <input type="hidden" name="id" value="<?php echo (int)$student['id']; ?>">
            <input type="text" name="ref_id" value="<?php echo htmlspecialchars($student['ref_id']); ?>" required><br>
            <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required><br>
            <input type="number" name="assignment" value="<?php echo (int)$student['assignment']; ?>" required><br>
            <input type="number" name="attend" value="<?php echo (int)$student['attend']; ?>" required><br>
            <input type="number" name="works" value="<?php echo (int)$student['works']; ?>" required><br>
            <input type="number" name="final" value="<?php echo (int)$student['final']; ?>" required><br>
            <button type="submit">Save Changes</button>
        </form>
        <a href="Grade.php">⬅️ Back to Grades</a>
    <?php endif; ?>
</div>
</body>
</html>
