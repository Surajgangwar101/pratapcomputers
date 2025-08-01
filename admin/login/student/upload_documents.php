<?php
include('../config/db.php');

// Upload form submit
if (isset($_POST['submit'])) {
    $student_id = $_POST['student_id'];
    $doc = $_FILES['document']['name'];
    $doc_tmp = $_FILES['document']['tmp_name'];
    $doc_folder = "../uploads/documents/" . $doc;

    if (move_uploaded_file($doc_tmp, $doc_folder)) {
        $update = "UPDATE students SET documents = '$doc' WHERE id = '$student_id'";
        if (mysqli_query($conn, $update)) {
            echo "<script>alert('Document uploaded successfully!');</script>";
        } else {
            echo "<script>alert('Database update failed.');</script>";
        }
    } else {
        echo "<script>alert('File upload failed!');</script>";
    }
}

// Fetch student list for dropdown
$students = mysqli_query($conn, "SELECT id, name FROM students ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Documents</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 30px; }
        .form-box { background: #fff; padding: 20px; max-width: 600px; margin: auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #ccc; }
        button { background: #007bff; color: #fff; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        h2 { text-align: center; color: #333; }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Upload Student Document</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Select Student</label>
        <select name="student_id" required>
            <option value="">-- Select Student --</option>
            <?php while ($row = mysqli_fetch_assoc($students)) {
                echo "<option value='{$row['id']}'>{$row['name']}</option>";
            } ?>
        </select>

        <label>Choose Document</label>
        <input type="file" name="document" required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">

        <button type="submit" name="submit">Upload</button>
    </form>
</div>

</body>
</html>
