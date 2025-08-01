<?php
include('../config/db.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM students WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $student = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('Student not found!'); window.location.href='view_students.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('No student ID provided!'); window.location.href='view_students.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile - <?php echo $student['name']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #f2f6fc;
            color: #333;
        }
        .header {
            background: #002244;
            color: #fff;
            padding: 25px;
            text-align: center;
        }
        .profile-container {
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .photo {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            border: 4px solid #007bff;
            margin-bottom: 15px;
        }
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .profile-header h2 {
            margin: 10px 0 5px;
            font-size: 24px;
            color: #002244;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        td.label {
            font-weight: 600;
            width: 30%;
            background: #f8f9fa;
            color: #002244;
        }
        .documents {
            margin-top: 20px;
        }
        .documents a {
            display: inline-block;
            margin: 8px 10px 0 0;
            background: #28a745;
            color: #fff;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
        }
        .documents a:hover {
            background: #218838;
        }
        .status-green {
            color: green;
            font-weight: bold;
        }
        .status-red {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Pratap Computer Institute</h1>
    <p>Near Honda Agency, Bhuta, Bareilly</p>
</div>

<div class="profile-container">
    <div class="profile-header">
        <img src="../uploads/photos/<?php echo $student['photo']; ?>" alt="Student Photo" class="photo">
        <h2><?php echo $student['name']; ?></h2>
    </div>

    <table>
        <tr><td class="label">Father's Name</td><td><?php echo $student['father_name']; ?></td></tr>
        <tr><td class="label">Mother's Name</td><td><?php echo $student['mother_name']; ?></td></tr>
        <tr><td class="label">DOB</td><td><?php echo $student['dob']; ?></td></tr>
        <tr><td class="label">Gender</td><td><?php echo $student['gender']; ?></td></tr>
        <tr><td class="label">Mobile</td><td><?php echo $student['mobile']; ?></td></tr>
        <tr><td class="label">Email</td><td><?php echo $student['email']; ?></td></tr>
        <tr><td class="label">Address</td><td><?php echo $student['address']; ?></td></tr>
        <tr><td class="label">Course</td><td><?php echo $student['course']; ?></td></tr>
        <tr><td class="label">Admission Date</td><td><?php echo $student['admission_date']; ?></td></tr>
    </table>

    <div class="documents">
        <h3>Document Status:</h3>
        <?php
        if (!empty($student['documents'])) {
            $docs = explode(",", $student['documents']);
            foreach ($docs as $doc) {
                echo "<a href='../uploads/documents/$doc' target='_blank'>📄 " . basename($doc) . "</a>";
            }
        } else {
            echo "<p class='status-red'>❌ Not Uploaded</p>";
        }
        ?>
    </div>
</div>

</body>
</html>
