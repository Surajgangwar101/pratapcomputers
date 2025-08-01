<?php
include('../config/db.php');

// Check if student ID is passed
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch student photo for deletion
    $photo_query = "SELECT photo FROM students WHERE id = $id";
    $photo_result = mysqli_query($conn, $photo_query);

    if ($photo_result && mysqli_num_rows($photo_result) > 0) {
        $photo_row = mysqli_fetch_assoc($photo_result);
        $photo_path = '../uploads/photos/' . $photo_row['photo'];

        // Delete student from database
        $delete_query = "DELETE FROM students WHERE id = $id";
        if (mysqli_query($conn, $delete_query)) {
            // Remove photo file if exists
            if (file_exists($photo_path)) {
                unlink($photo_path);
            }
            echo "<script>alert('Student deleted successfully!'); window.location.href='view_students.php';</script>";
        } else {
            echo "<script>alert('Error deleting student.'); window.location.href='view_students.php';</script>";
        }
    } else {
        echo "<script>alert('Student not found.'); window.location.href='view_students.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='view_students.php';</script>";
}
?>
