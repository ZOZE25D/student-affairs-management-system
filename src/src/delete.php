<?php
include("connection.php");

// Step 1: If a search is submitted
$searchName = $_GET['name'] ?? '';

if (isset($_GET['delete_id'])) {
    // Step 2: If a delete request is made
    $id = intval($_GET['delete_id']);
    if ($id) {
        $stmt = $con->prepare("DELETE FROM grades WHERE id=?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            header("Location: delete.php?success=1");
            exit();
        } else {
            echo "Error deleting: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search and Delete Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Search Student to Delete</h2>

    <?php if (isset($_GET['success'])): ?>
        <p style="color: green;">✅ Student deleted successfully!</p>
    <?php endif; ?>

    <form method="get">
        <input type="text" name="name" placeholder="Enter student name" value="<?php echo htmlspecialchars($searchName); ?>" required>
        <button type="submit">Search</button>
    </form>

    <?php
    if (!empty($searchName)) {
        $stmt = $con->prepare("SELECT * FROM grades WHERE name LIKE ?");
        $likeName = "%$searchName%";
        $stmt->bind_param("s", $likeName);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<h3>Search Results:</h3>";
            echo "<table border='1' cellpadding='8'>";
            echo "<tr><th>Ref ID</th><th>Name</th><th>Action</th></tr>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['ref_id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td><a href='delete.php?delete_id=" . $row['id'] . "' onclick='return confirm(\"Are you sure you want to delete this student?\")'>🗑️ Delete</a></td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<p style='color:red;'>❌ No student found with that name.</p>";
        }
    }
    ?>

    <br><a href="Grade.php">⬅️ Back to Grades</a>
</div>
</body>
</html>
