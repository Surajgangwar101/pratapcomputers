<?php
include('../config/db.php');

// Handle promotion form submit
if (isset($_POST['submit'])) {
    $student_id = $_POST['student_id'];
    $new_course = $_POST['new_course'];

    $query = "UPDATE students SET course = '$new_course' WHERE id = '$student_id'";
    $run = mysqli_query($conn, $query);

    if ($run) {
        echo "<script>alert('Student promoted successfully!');</script>";
    } else {
        echo "<script>alert('Failed to promote student.');</script>";
    }
}

// Fetch all students
$students = mysqli_query($conn, "SELECT id, name, course FROM students ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Promote Students</title>
    <style>
        body { font-family: Arial; background: #f7f7f7; padding: 40px; }
        .form-box { background: #fff; padding: 20px; max-width: 600px; margin: auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #ccc; }
        button { background: #28a745; color: #fff; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #218838; }
        h2 { text-align: center; color: #333; }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Promote Student</h2>
    <form method="POST">
        <label>Select Student</label>
        <select name="student_id" required>
            <option value="">-- Select Student --</option>
            <?php while ($row = mysqli_fetch_assoc($students)) {
                echo "<option value='{$row['id']}'>{$row['name']} (Current: {$row['course']})</option>";
            } ?>
        </select>

        <label>Promote To Course / Class</label>
        <input type="text" name="new_course" placeholder="Enter new course or class name" required>

        <button type="submit" name="submit">Promote</button>
    </form>
</div>

</body>
</html>
