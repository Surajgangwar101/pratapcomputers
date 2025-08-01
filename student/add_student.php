<?php
// Include DB connection
include('../config/db.php');

// Form submit check
if (isset($_POST['submit'])) {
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

    // Photo Upload
    $photo = $_FILES['photo']['name'];
    $photo_tmp = $_FILES['photo']['tmp_name'];
    $photo_path = "../uploads/photos/" . $photo;
    move_uploaded_file($photo_tmp, $photo_path);

    // Insert into DB
    $sql = "INSERT INTO students (name, father_name, mother_name, dob, gender, mobile, email, address, course, admission_date, photo) 
            VALUES ('$name', '$father', '$mother', '$dob', '$gender', '$mobile', '$email', '$address', '$course', '$admission_date', '$photo')";
    
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Student added successfully!'); window.location.href='view_students.php';</script>";
    } else {
        echo "<script>alert('Error while adding student!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 30px; }
        .form-container { background: #fff; padding: 20px; max-width: 600px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, textarea { width: 100%; padding: 8px; margin-bottom: 10px; }
        button { background: #28a745; color: white; padding: 10px 15px; border: none; cursor: pointer; }
        button:hover { background: #218838; }
        h2 { text-align: center; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add New Student</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Student Name</label>
        <input type="text" name="name" required>

        <label>Father's Name</label>
        <input type="text" name="father_name" required>

        <label>Mother's Name</label>
        <input type="text" name="mother_name" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">--Select Gender--</option>
            <option>Male</option>
            <option>Female</option>
        </select>

        <label>Mobile Number</label>
        <input type="text" name="mobile" required>

        <label>Email</label>
        <input type="email" name="email">

        <label>Address</label>
        <textarea name="address" required></textarea>

        <label>Course</label>
        <input type="text" name="course" required>

        <label>Admission Date</label>
        <input type="date" name="admission_date" required>

        <label>Student Photo</label>
        <input type="file" name="photo" accept="image/*" required>

        <button type="submit" name="submit">Add Student</button>
    </form>
</div>

</body>
</html>
