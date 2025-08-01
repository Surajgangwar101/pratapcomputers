<?php
include('../config/db.php');

// Check if ID is set
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch student data
    $sql = "SELECT * FROM students WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('Student not found.'); window.location.href='view_students.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Invalid Request'); window.location.href='view_students.php';</script>";
    exit();
}

// Handle form submission
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $father = $_POST['father_name'];
    $mother = $_POST['mother_name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $course = $_POST['course'];
    $admission_date = $_POST['admission_date'];

    $update_query = "UPDATE students SET 
                        name='$name', father_name='$father', mother_name='$mother', dob='$dob', 
                        gender='$gender', mobile='$mobile', email='$email', address='$address', 
                        course='$course', admission_date='$admission_date'
                    WHERE id=$id";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Student updated successfully.'); window.location.href='view_students.php';</script>";
        exit();
    } else {
        echo "<script>alert('Update failed.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
        body { font-family: Arial; background: #f9f9f9; padding: 30px; }
        .form-container { background: #fff; padding: 20px; max-width: 600px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, textarea { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        h2 { text-align: center; color: #333; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Edit Student</h2>
    <form method="POST">
        <label>Student Name</label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>

        <label>Father's Name</label>
        <input type="text" name="father_name" value="<?php echo $row['father_name']; ?>" required>

        <label>Mother's Name</label>
        <input type="text" name="mother_name" value="<?php echo $row['mother_name']; ?>" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" value="<?php echo $row['dob']; ?>" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="Male" <?php if($row['gender'] == 'Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($row['gender'] == 'Female') echo 'selected'; ?>>Female</option>
        </select>

        <label>Mobile Number</label>
        <input type="text" name="mobile" value="<?php echo $row['mobile']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $row['email']; ?>">

        <label>Address</label>
        <textarea name="address" required><?php echo $row['address']; ?></textarea>

        <label>Course</label>
        <input type="text" name="course" value="<?php echo $row['course']; ?>" required>

        <label>Admission Date</label>
        <input type="date" name="admission_date" value="<?php echo $row['admission_date']; ?>" required>

        <button type="submit" name="update">Update Student</button>
    </form>
</div>

</body>
</html>