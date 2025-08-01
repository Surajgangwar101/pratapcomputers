<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Getting form values
    $name = htmlspecialchars($_POST['name']);
    $father_name = htmlspecialchars($_POST['father_name']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $contact = $_POST['contact'];
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $address = htmlspecialchars($_POST['address']);
    $class = htmlspecialchars($_POST['class']);
    $previous_school = htmlspecialchars($_POST['previous_school']);
    $marks = $_POST['marks'];
    $course = $_POST['course'];
    $emergency_contact = htmlspecialchars($_POST['emergency_contact']);
    $emergency_contact_number = $_POST['emergency_contact_number'];

    // File uploads
    $photo = $_FILES['photo']['name'];
    $marksheet = $_FILES['marksheet']['name'];

    // File upload destination
    $target_dir = "uploads/";
    $target_photo = $target_dir . basename($photo);
    $target_marksheet = $target_dir . basename($marksheet);

    // Max file size (in bytes)
    $maxFileSize = 5 * 1024 * 1024; // 5 MB

    // Allowed file types
    $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $allowedFileTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/gif'];

    // Check file size
    if ($_FILES['photo']['size'] > $maxFileSize || $_FILES['marksheet']['size'] > $maxFileSize) {
        echo "File size exceeds the limit of 5MB.";
        exit;
    }

    // Check file types
    if (!in_array($_FILES['photo']['type'], $allowedImageTypes)) {
        echo "Invalid photo file type. Only JPEG, PNG, and GIF are allowed.";
        exit;
    }

    if (!in_array($_FILES['marksheet']['type'], $allowedFileTypes)) {
        echo "Invalid marksheet file type. Only PDF, JPEG, PNG, and GIF are allowed.";
        exit;
    }

    // Check for file upload errors
    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK || $_FILES['marksheet']['error'] !== UPLOAD_ERR_OK) {
        echo "File upload error!";
        exit;
    }

    // Move uploaded files to the target directory
    move_uploaded_file($_FILES['photo']['tmp_name'], $target_photo);
    move_uploaded_file($_FILES['marksheet']['tmp_name'], $target_marksheet);

    // Database insertion logic here
    $stmt = $conn->prepare("INSERT INTO students (name, father_name, dob, gender, contact, email, address, class, previous_school, marks, course, emergency_contact, emergency_contact_number, photo, marksheet) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $father_name, $dob, $gender, $contact, $email, $address, $class, $previous_school, $marks, $course, $emergency_contact, $emergency_contact_number, $target_photo, $target_marksheet]);

    // Success or failure message
    if ($stmt->rowCount() > 0) {
        echo "Student successfully added!";
        // You can redirect the user here to another page or show a success message
    } else {
        echo "Failed to add student.";
    }
}
?>

