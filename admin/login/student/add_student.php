<?php
include('../config/db.php');

// Error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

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
    $roll_number = $_POST['roll_number'];

    $photo_name = time() . '_' . $_FILES['photo']['name'];
    $photo_tmp = $_FILES['photo']['tmp_name'];
    $photo_folder = "../uploads/photos/";

    if (!is_dir($photo_folder)) {
        mkdir($photo_folder, 0777, true);
    }

    $photo_path = $photo_folder . $photo_name;

    $documents_folder = "../uploads/documents/";
    if (!is_dir($documents_folder)) {
        mkdir($documents_folder, 0777, true);
    }

    $uploaded_documents = [];
    if (!empty($_FILES['documents']['name'][0])) {
        foreach ($_FILES['documents']['name'] as $index => $doc_name) {
            $doc_tmp = $_FILES['documents']['tmp_name'][$index];
            $doc_unique_name = time() . '_' . basename($doc_name);
            $doc_target_path = $documents_folder . $doc_unique_name;

            if (move_uploaded_file($doc_tmp, $doc_target_path)) {
                $uploaded_documents[] = $doc_unique_name;
            }
        }
    }
    $documents_str = implode(',', $uploaded_documents);

    if (move_uploaded_file($photo_tmp, $photo_path)) {
        $sql = "INSERT INTO students 
            (name, father_name, mother_name, dob, gender, mobile, email, address, course, admission_date, roll_number, photo, documents)
            VALUES 
            ('$name', '$father', '$mother', '$dob', '$gender', '$mobile', '$email', '$address', '$course', '$admission_date', '$roll_number', '$photo_name', '$documents_str')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('✅ Student added successfully!'); window.location.href='view_students.php';</script>";
        } else {
            echo "<script>alert('❌ Database Error: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('❌ Failed to upload photo.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #667eea, #764ba2);
      font-family: 'Segoe UI', sans-serif;
    }
    .container {
      background-color: #fff;
      padding: 30px;
      border-radius: 12px;
      margin-top: 40px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.2);
      animation: fadeIn 1s ease-in-out;
    }
    @keyframes fadeIn {
      0% { opacity: 0; transform: translateY(-20px); }
      100% { opacity: 1; transform: translateY(0); }
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }
    label {
      font-weight: 600;
    }
    button {
      background: #007bff;
      color: #fff;
      border: none;
    }
    button:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div class="container col-md-8">
    <h2><i class="fas fa-user-plus"></i> Add New Student</h2>
    <form method="POST" enctype="multipart/form-data">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label><i class="fas fa-user"></i> Student Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label><i class="fas fa-id-badge"></i> Roll Number</label>
          <input type="text" name="roll_number" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label><i class="fas fa-male"></i> Father's Name</label>
          <input type="text" name="father_name" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label><i class="fas fa-female"></i> Mother's Name</label>
          <input type="text" name="mother_name" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label><i class="fas fa-calendar"></i> Date of Birth</label>
          <input type="date" name="dob" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label><i class="fas fa-venus-mars"></i> Gender</label>
          <select name="gender" class="form-control" required>
            <option value="">--Select Gender--</option>
            <option>Male</option>
            <option>Female</option>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label><i class="fas fa-phone"></i> Mobile Number</label>
          <input type="text" name="mobile" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label><i class="fas fa-envelope"></i> Email</label>
          <input type="email" name="email" class="form-control">
        </div>
        <div class="col-md-12 mb-3">
          <label><i class="fas fa-home"></i> Address</label>
          <textarea name="address" class="form-control" required></textarea>
        </div>
        <div class="col-md-6 mb-3">
          <label><i class="fas fa-book"></i> Course</label>
          <input type="text" name="course" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label><i class="fas fa-calendar-plus"></i> Admission Date</label>
          <input type="date" name="admission_date" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label><i class="fas fa-image"></i> Student Photo</label>
          <input type="file" name="photo" class="form-control" accept="image/*" required>
        </div>
        <div class="col-md-6 mb-3">
          <label><i class="fas fa-file-upload"></i> Upload Documents (PDF/ZIP)</label>
          <input type="file" name="documents[]" class="form-control" multiple accept="application/pdf,application/zip">
        </div>
        <div class="col-12">
          <button type="submit" name="submit" class="btn btn-primary btn-lg mt-3 w-100">
            <i class="fas fa-plus-circle"></i> Add Student
          </button>
        </div>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>